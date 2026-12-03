# ENTERPRISE SOFTWARE ARCHITECTURE, PERFORMANCE & SCALABILITY DIAGNOSTIC

## 1. Executive Summary

This diagnostic report evaluates the current custom PHP MVC architecture (etromo CRM/EMS) to determine its scalability limits, performance bottlenecks, and security posture. 

The current system is built as a **traditional monolithic LAMP/WAMP application** utilizing PHP 8.2, native PDO for MySQL interactions, and a custom routing engine without third-party frameworks like Laravel or Symfony.

**Verdict:** The application is highly optimized for low-overhead execution (no Composer bloat) and functions exceptionally well as an MVP or for small-to-medium enterprises (SMEs) with up to 1,000 active users. However, **it is fundamentally synchronous and stateful at the web-server level**, meaning it will catastrophicly fail under high-concurrency loads (e.g., 10,000 concurrent users or 1,000 requests/second) due to connection exhaustion, blocking external API calls, and synchronous filesystem operations.

---

## 2. Current Architecture

* **Programming Language:** PHP 8.2
* **Framework:** Custom MVC (No external vendor dependencies)
* **Routing:** Regex-based front-controller pattern (`backend/routes/web.php` via `index.php`)
* **Database:** MySQL/MariaDB accessed via native PHP PDO.
* **ORM:** None. Direct SQL queries using PDO prepared statements.
* **Web Server:** Apache / Nginx (Currently deployed in a local/XAMPP-like environment but expected to be Linux/Nginx in production).
* **Caching:** None at the application level (Sessions are standard PHP file-based sessions).
* **Queues/Workers:** None. All processing (including Webhooks and API calls) is entirely synchronous.
* **File Storage:** Local filesystem (`move_uploaded_file` to `/uploads` directory).

---

## 3. Architecture Diagram

```text
                         USERS / WEBHOOKS
                           |
                           v
                    +-------------+
                    | DNS / HTTPS |
                    +-------------+
                           |
                           v
                 +-------------------+
                 | Apache / Nginx    |
                 +-------------------+
                           |
                           v
                 +-------------------+
                 | PHP-FPM / Mod_PHP |
                 | (index.php)       |
                 +-------------------+
                    /       |       \
                   /        |        \
                  v         v         v
             Controllers  Services  Middleware
                  |         |         |
                  |         v         |
                  |   External APIs   |
                  |  (WhatsApp, RZP)  |
                  +---------+---------+
                       |
                       v
                 +-------------+
                 | PDO (MySQL) |
                 +-------------+
                       |
                       v
                 +-------------+
                 | MySQL DB    |
                 +-------------+
                       
* Note: Redis Cache, RabbitMQ, and Cloud Object Storage are currently ABSENT.
```

---

## 4. Request Flow Diagram

**Example Flow: Submitting a Lead via Webhook**
```text
Third-party source (e.g., Meta)
 ↓
HTTP POST Request
 ↓
Apache/Nginx
 ↓
PHP Worker (index.php)
 ↓
Router (web.php) regex match `/api/leads/webhook`
 ↓
WebhookController->handleLeadWebhook()
 ↓
LeadController->webhook()
 ↓
PDO `INSERT INTO leads` (Locks row/table if highly concurrent)
 ↓
LeadLifecycleService / AutomationRunner (Synchronous)
 ↓
cURL call to WhatsApp API (`curl_exec` blocks execution for 500ms-2s)
 ↓
PDO `UPDATE` (Log interaction)
 ↓
HTTP 200 OK Response
```
**Bottleneck:** The HTTP connection is held open until the database writes *and* the WhatsApp API responds.

---

## 5. Database Architecture

* **Engine:** MySQL/MariaDB
* **Connection Handling:** Handled via a Singleton in `backend/config/database.php` (`getDB()`). Uses `PDO::ATTR_PERSISTENT => true`. 
* **Self-Healing Schema:** The `ensureColumn()` helper in `database.php` runs `DESCRIBE $tableName`. While it caches in-memory per request, if triggered incorrectly during a web request, it forces a schema read, which is an immediate bottleneck at scale.
* **Multi-tenancy:** Handled logically via middleware (`resolveOrganization()`), appending `org_id` context.

---

## 6. API Architecture

| Endpoint | Method | Auth | Sync/Async | External Calls | Risk |
| -------- | ------ | ---- | ---------: | -------------: | ---- |
| `/api/whatsapp/send` | POST | Session | Sync | WhatsApp Cloud API | 🔴 High (Blocks on cURL) |
| `/api/leads/webhook` | POST | None (CSRF Exempt) | Sync | Potentially WhatsApp/Email | 🔴 High (Webhook timeout risk) |
| `/api/tasks/chat` | GET/POST | Session | Sync | None | 🟡 Med (DB Polling) |
| `/admin/leads/upload` | POST | Session | Sync | None | 🔴 High (Memory limit risk) |

---

## 7. External Integration Map

* **WhatsApp Cloud API:** (`backend/services/WhatsAppService.php`). Calls are made via synchronous `curl_exec()`.
* **Razorpay:** (`backend/services/RazorpayService.php`). Verifications and checkouts are synchronous.
* **AI Provider:** (`backend/services/AiService.php`). 

**Failure Mode:** If the WhatsApp API experiences a 5-second delay, the PHP worker is paralyzed for 5 seconds. If 200 leads are imported simultaneously triggering 200 WhatsApp messages, 200 PHP workers will lock up, crashing the application (504 Gateway Timeout).

---

## 8. File Upload & Storage Architecture

* **Mechanism:** Handled via native `$_FILES` and `move_uploaded_file()`.
* **Location:** Local disk (`APP_ROOT . '/uploads'`).
* **Evidence:** `TaskController.php` (Lines 73-83) and `EmployeeController.php` (Lines 450-471).

**Bottleneck & Risk:** 
1. Files are stored on the local app server. If you scale horizontally (add a second Apache server), files uploaded to Server A will be 404 Not Found on Server B.
2. Large uploads block PHP workers.
3. Disk exhaustion is a single point of failure.

---

## 9. Authentication & Security Architecture

* **Sessions:** Standard PHP sessions (`ETROMO_SESS`) configured for 7200s lifetime. 
* **CSRF Protection:** Custom `verifyCsrf()` implementation validating against header `HTTP_X_CSRF_TOKEN` or body payload. 
* **Multi-tenant Isolation:** `resolveOrganization()` handles tenancy.
* **Risk (P1):** File uploads (like documents/logos in `SettingsController.php` and `EmployeeController.php`) rely heavily on file extension checks. If MIME types are spoofed, RCE via malicious PHP upload is theoretically possible if the `/uploads` directory allows PHP execution in Apache.

---

## 10. Performance Bottlenecks

1. **Synchronous Webhooks:** (`WebhookController.php`). Webhooks from Meta expect a 200 OK within 3-5 seconds. By processing the webhook synchronously (and potentially making outbound API calls), you risk Meta disabling your webhook endpoint due to timeouts.
2. **Global Input Buffering:** `file_get_contents('php://input')` is stored in `$GLOBALS['_RAW_INPUT']`. For very large JSON payloads (e.g., bulk lead imports), this doubles memory usage.
3. **Regex Routing:** Iterating through 200+ routes with `preg_replace` and `preg_match` in `web.php` takes CPU time on every single request.

---

## 11. Concurrency & Race Conditions

**Evidence:** 
* Attendance clock-ins (`AttendanceController.php`).
* Lead assignments (`DistributeController.php` / `LeadController.php`).

If two requests attempt to claim or update the same lead at the exact same millisecond, there is no evidence of pessimistic locking (`SELECT ... FOR UPDATE`) or optimistic locking (versioning) in the custom framework. This leads to **Lost Updates** and **Double Assignments**.

---

## 12. 1,000 Requests/Second Simulation

**Trigger:** 1,000 employees click "Clock In" or "Submit Lead" simultaneously.
**Immediate Effect:** Apache/Nginx assigns 1,000 PHP-FPM workers.
**First Bottleneck:** `pm.max_children` is likely set to 50 or 150. Request 151+ is queued.
**Secondary Bottleneck:** The 150 active workers attempt to open PDO connections to MySQL. MySQL `max_connections` (default 151) is exhausted.
**Failure Mode:** `PDOException: Connection failed`. Application throws 503/500 errors to 85% of users.

---

## 13. 10,000 Requests/Second Simulation

At 10,000 req/sec, the server's TCP stack and RAM will instantly exhaust. The synchronous nature of the app guarantees total catastrophic failure within 2 seconds. **Requires immediate architectural shift to Message Queues and Load Balancers.**

---

## 14. Cloud Infrastructure Risks

* **Stateful Sessions:** Because sessions are handled by the local PHP file system, you cannot use an AWS Application Load Balancer to distribute traffic to multiple servers without enabling "Sticky Sessions" (which breaks true load balancing).
* **Local Storage:** `move_uploaded_file` ties you to a single physical disk.

---

## 15. Database Scaling Risks

* **Direct Connections:** Every PHP request opens/resumes a direct connection to MySQL. 
* **N+1 Queries:** Since there is no ORM with eager loading, dashboards looping through employee lists and querying stats per employee will trigger thousands of queries per page load.

---

## 16. API Scaling Risks

* Third-party timeouts (`AiService.php`, `WhatsAppService.php`) run inside the PHP HTTP thread. 
* Rate limits from Meta will cause synchronous errors to propagate directly to the user interface.

---

## 17. File/Storage Scaling Risks

* Uploading a 50MB Lead CSV ties up a PHP worker for the duration of the upload and parsing. 
* Need migration to **AWS S3** or similar Object Storage via presigned URLs.

---

## 18. Cache Requirements

**Redis is MANDATORY for:**
1. **Sessions:** Move `session.save_handler` to `redis` to allow horizontal server scaling.
2. **Tenant Settings:** `resolveOrganization()` queries the DB on every request. This MUST be cached.
3. **Dashboards:** Statistical `COUNT()` and `SUM()` queries should be cached and invalidated only on write.

---

## 19. Queue Requirements

**RabbitMQ or Redis Queue is MANDATORY for:**
1. WhatsApp API calls (`WhatsAppService.php`).
2. AI prompt generation (`AiService.php`).
3. Bulk Lead Distribution (`DistributeController.php`).
4. Incoming Webhooks (Acknowledge immediately, process later).

---

## 20. Single Points of Failure

* **Server:** Single Apache/PHP instance.
* **Database:** Single MySQL Master (No read-replicas).
* **Storage:** Local disk `/uploads`.

---

## 21. Failure Scenarios

**Scenario:** External API (WhatsApp) becomes unavailable.
* **Trigger:** Meta API goes down.
* **Effect:** `curl_exec` in `WhatsAppService.php` hangs until its default timeout (often 30s or 60s).
* **Impact:** PHP workers get stuck waiting. All 150 workers are occupied within seconds. The entire CRM goes down for *all* users, even those not sending WhatsApp messages.
* **Fix:** Move WhatsApp sending to an asynchronous worker queue.

---

## 22. Capacity Model

* **PHP Workers:** Estimated max ~150-250 per 8GB RAM server.
* **Database Connections:** Limited to `max_connections` (usually 151).
* **Synchronous Throughput:** Estimated ~150 requests/second max before degradation.
* **Disk IOPS:** High risk during CSV uploads and Dashboard heavy queries.

---

## 23. Load Testing Plan

1. **API Integration Stress:** Use `k6` to send 500 concurrent webhooks to `/api/leads/webhook`. Expect 504 Timeouts.
2. **Concurrent Login:** Use `JMeter` to simulate 2,000 employees logging in at 9:00 AM.
3. **Dashboard Soak Test:** Continuously hit `/admin/dashboard` with 50 concurrent users for 30 minutes to monitor DB CPU exhaustion.

---

## 24. P0/P1/P2/P3 Issue List

* 🔴 **P0 (Critical): Synchronous Third-Party APIs.** `WhatsAppService.php` uses blocking cURL. Will crash the server during bulk actions or API outages.
* 🔴 **P0 (Critical): Local File Storage.** `move_uploaded_file` prevents horizontal server scaling.
* 🟠 **P1 (High): Stateful Sessions.** Sessions stored on disk prevent load balancing.
* 🟠 **P1 (High): Missing DB Connection Pooling.** Direct PDO connections will cause `max_connections` errors under load.
* 🟡 **P2 (Medium): Global Input Buffering.** `file_get_contents('php://input')` cached globally uses excess memory on large payloads.
* 🔵 **P3 (Improvement): Regex Routing.** Loop-based regex routing in `web.php` is slow for 200+ routes. 

---

## 25. Architecture Scorecard

| Area | Score | Reason |
| --- | --- | --- |
| Architecture | 60/100 | Clean MVC, but inherently synchronous. |
| Database | 70/100 | Lean PDO, but lacks connection pooling. |
| API | 50/100 | Synchronous blocking calls to external providers. |
| Security | 85/100 | Good CSRF and Tenant middleware present. |
| Scalability | 30/100 | Cannot scale horizontally out-of-the-box. |
| Reliability | 40/100 | Cascading failures highly likely on API timeouts. |
| Performance | 75/100 | Very fast for single requests (no framework bloat). |
| File Storage | 20/100 | Local disk only. Fatal for scaling. |
| **Overall** | **53/100** | **Solid SME platform, requires refactoring for Enterprise scale.** |

---

## 26. Immediate Fixes (Next 7 Days)

1. Set strict low timeouts on all `curl_setopt` calls in `WhatsAppService.php` and `AiService.php` (e.g., `CURLOPT_TIMEOUT => 3`).
2. Add an explicit check in `database.php` to prevent `ensureColumn()` from ever firing during web requests.
3. Secure the `/uploads` directory via `.htaccess` or Nginx config to completely disable PHP execution within that folder.

---

## 27. 30-Day Roadmap (Harden & Cache)

1. **Redis Sessions:** Migrate PHP sessions from disk to Redis.
2. **ProxySQL:** Install ProxySQL between the PHP app and MySQL to handle connection pooling.
3. **Database Indexing:** Audit slow queries on the `leads` and `attendance` tables and add composite indexes.

---

## 28. 90-Day Roadmap (Queue & Scale)

1. **Message Queue:** Implement RabbitMQ or Redis Queues.
2. **Async Webhooks:** Rewrite `/api/leads/webhook` to instantly push data to a queue and return 200 OK.
3. **Async Notifications/APIs:** Move all WhatsApp, Email, and Push Notifications to background workers.
4. **Cloud Storage:** Replace `move_uploaded_file()` with an S3-compatible SDK (e.g., AWS S3 or Cloudflare R2).

---

## 29. Future Enterprise Architecture

```text
CURRENT
   ↓
HARDEN (Timeouts, Indexes, ProxySQL)
   ↓
CACHE (Redis Sessions & Dashboard Data)
   ↓
QUEUE (RabbitMQ for WhatsApp/Webhooks)
   ↓
SCALE (AWS ALB + Multiple PHP Nodes)
   ↓
HIGH AVAILABILITY (Multi-AZ DB Replicas + S3 Storage)
```

---

## 30. Final Principal Architect Verdict

The codebase demonstrates a highly capable, zero-bloat PHP implementation that is lightning-fast for single-user testing. However, the architectural foundation relies completely on **Synchronous Processing** and **Stateful Local Storage**. 

If launched tomorrow to 10,000 users, **it will fail catastrophically at the Web Server layer** due to PHP worker exhaustion caused by database locks and external API timeouts. 

You do NOT need to rewrite the software into microservices. You DO need to decouple your slow operations (file uploads, API calls, webhooks) from your fast HTTP request/response cycle by implementing **Redis** and a **Message Queue**. Once those two technologies are integrated, this custom PHP application will easily handle enterprise-level traffic.

**🔴 Critical Bottleneck:** `WhatsAppService.php` (Synchronous cURL)
**🟠 Scaling Risk:** `web.php` (Regex Routing loop) & PDO Direct connections.
**🟡 Needs Monitoring:** `uploads/` directory disk usage.
**🟢 Healthy:** Core MVC pattern, CSRF protection, and zero-dependency footprint.
