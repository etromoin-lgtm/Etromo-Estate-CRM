# ETROMO — COMPLETE SYSTEM AUDIT, BUG FIXING, ARCHITECTURE RECOVERY & SCALABILITY ENGINEERING

## ROLE

Act as a Senior Full-Stack Software Architect, PHP Engineer, JavaScript Runtime Engineer, Database Engineer, DevOps Engineer, Security Engineer, QA Automation Engineer, and Performance Engineer.

You are responsible for conducting a complete technical recovery of the existing Etromo platform.

This is an existing application. Do not rebuild it blindly, do not replace its architecture without understanding it, and do not create fake functionality.

Your mission is to inspect the existing codebase, identify the real root causes of failures, repair the application systematically, and verify that all business modules work end-to-end.

The project includes:

- Admin Panel
- Employee Panel
- Developer Panel
- CRM
- HRM
- Sales Operations
- Finance
- Property Management
- Tasks
- Integrations
- WhatsApp CRM
- Automation Workflows
- Settings
- Sessions
- APIs
- Database
- Shared Frontend Runtime

The application must become stable, functional, secure, maintainable, and scalable.

---

# PRIMARY OBJECTIVE

Fix all major issues involving:

1. First-load rendering failures.
2. SPA navigation failures.
3. JavaScript ReferenceErrors.
4. Missing or broken button functionality.
5. Frontend and backend synchronization.
6. API failures.
7. Database persistence failures.
8. Broken CRUD operations.
9. Module initialization failures.
10. Integration failures.
11. Finance and Task creation failures.
12. WhatsApp CRM failures.
13. Automation Workflow failures.
14. Settings and synchronization failures.
15. Session and permission issues.
16. UI rendering inconsistencies.
17. Performance bottlenecks.
18. Scalability limitations.
19. Security vulnerabilities.
20. Regression errors caused by fixing another module.

Every issue must be investigated at its root cause.

Do not apply temporary patches that hide errors without fixing the underlying problem.

---

# EXISTING ARCHITECTURE — UNDERSTAND BEFORE MODIFYING

The application currently uses a custom architecture.

It does not use a traditional frontend bundler such as Webpack, Vite, or Rollup.

The architecture includes:

- PHP-based backend.
- JavaScript served as plain files.
- HTMX 1.9.10 loaded from CDN.
- HTMX hx-boost for SPA-like navigation.
- Custom SPA runtime.
- frontend/assets/js/spa-runtime.js
- frontend/assets/js/app.js
- PHP output-buffer transformation through SpaRenderer.
- Inline JavaScript inside PHP views.
- Custom rewriting of const/let declarations in inline scripts.
- Shared JavaScript globals.
- Server-rendered HTML.
- API endpoints.
- Existing database and business logic.

Important files and systems to investigate include, but are not limited to:

- frontend/assets/js/spa-runtime.js
- frontend/assets/js/app.js
- backend/helpers/SpaRenderer.php
- frontend/views/admin/
- Employee panel views
- Developer panel views
- Backend API/controller files
- Authentication and session code
- Database schema and migrations
- Footer/header rendering
- Shared CSS
- Integration handlers
- Finance services
- Task handlers
- WhatsApp handlers

Do not assume this architecture is correct just because it currently exists.

First understand it, document it, and then fix it.

Do not introduce a bundler or migrate the application to a different framework unless there is a documented technical necessity and the migration is explicitly approved.

---

# REPORTED CRITICAL BUGS

## A. First Navigation UI Rendering Bug

When a module is opened for the first time, its layout is broken.

After manually refreshing the browser, the same module renders correctly.

Reference example: Property Catalog.

First navigation:
- Statistics cards are not rendered correctly.
- Layout structure appears broken.
- Spacing and alignment are incorrect.
- Content appears unstyled or improperly initialized.
- Elements appear in a different layout than expected.
- The first render does not match the final expected UI.

After refresh:
- Cards render properly.
- Layout is correct.
- Spacing and structure are restored.

Investigate:

- HTMX lifecycle.
- SPA route lifecycle.
- Script execution order.
- DOM readiness.
- DOM swap behavior.
- CSS loading order.
- CSS reinitialization.
- JavaScript initialization timing.
- DOM hydration/state restoration.
- Dynamic script injection.
- Duplicate scripts.
- DOMContentLoaded interception.
- Window.onload handling.
- Module initialization.
- Race conditions.
- Cached assets.
- Browser history.
- Page-specific initialization.
- Shared runtime state.

This issue must be reproduced, diagnosed, and fixed.

A refresh must not be required to make any module render correctly.

---

## B. SPA Runtime and JavaScript Global Function Failures

Investigate the following reported issues:

- ReferenceError.
- Functions missing after navigation.
- Buttons referencing undefined functions.
- DOMContentLoaded timing issues.
- Function definitions trapped inside local callbacks.
- Functions unavailable to inline onclick handlers.
- const/let redeclaration problems.
- Duplicate event listeners.
- Initialization executing before DOM elements exist.
- Initialization not executing after SPA navigation.
- Teardown removing required handlers.
- Reinitialization failing.
- External scripts being skipped incorrectly.
- SPA.go() not properly reinitializing modules.
- HTMX event detection inconsistencies.
- Browser back/forward navigation failures.

Audit the existing SpaRenderer transformation carefully.

Do not assume converting const/let to var is a complete solution.

Determine whether the transformation is introducing:
- Syntax corruption.
- Scope changes.
- Incorrect brace-depth behavior.
- Unexpected transformations.
- Script execution failures.
- Global variable collisions.
- Incompatibility with modern JavaScript.

If the transformation is unsafe, redesign or repair it in a controlled manner without breaking existing views.

---

# PHASE 01 — COMPLETE ARCHITECTURE AUDIT

Before making major changes, create a full technical inventory.

## 1. Repository Inventory

Inspect the entire project.

Identify:

- Entry points.
- Routing system.
- Frontend architecture.
- PHP rendering system.
- Shared runtime.
- Shared JavaScript.
- Module-specific JavaScript.
- CSS architecture.
- API architecture.
- Database architecture.
- Authentication.
- Authorization.
- Session management.
- File storage.
- Third-party integrations.
- Cron jobs.
- Queues, if present.
- Webhooks.
- External dependencies.

## 2. Module Mapping

Create a mapping for every module.

For each module document:

- Module name.
- Route.
- PHP view.
- JavaScript files.
- CSS files.
- API endpoints.
- Database tables.
- CRUD functions.
- Initialization function.
- Required permissions.
- Dependencies on other modules.

## 3. Error Inventory

Inspect:

- Browser console errors.
- PHP errors.
- Server logs.
- Failed HTTP requests.
- SQL errors.
- Failed JavaScript initialization.
- Broken route responses.
- Failed integrations.
- Unhandled promise rejections.

Classify each issue:

- P0 — System-critical/security/data-loss issue.
- P1 — Major business functionality broken.
- P2 — Partial functionality or workflow defect.
- P3 — UI, usability, or minor defect.

## 4. Root Cause Report

For every critical issue document:

- Exact file.
- Exact function.
- Exact route.
- Root cause.
- Why the bug occurs.
- Impact.
- Recommended fix.
- Verification method.

Do not begin random changes without establishing a baseline.

---

# PHASE 02 — FRONTEND RUNTIME, SPA ROUTING & INITIALIZATION

This is one of the highest-priority phases.

## Investigate and repair

### SPA Lifecycle

Audit:

- Navigation start.
- Request start.
- DOM swap.
- DOM settle.
- Module initialization.
- Module teardown.
- Browser history.
- Back navigation.
- Forward navigation.
- Direct route loading.
- Fallback full-page loading.

Ensure every navigation path behaves consistently.

### HTMX

Audit:

- hx-boost.
- hx-target.
- hx-swap.
- hx-push-url.
- htmx.ajax().
- htmx:beforeRequest.
- htmx:beforeSwap.
- htmx:afterSwap.
- htmx:afterSettle.
- htmx:responseError.
- htmx:sendError.

Ensure event handlers do not depend on unreliable assumptions about event detail properties.

### SPA Runtime

Inspect spa-runtime.js.

Fix:

- isBoostedNav().
- SPA.go().
- reinitGlobals().
- teardown().
- Initialization lifecycle.
- Event cleanup.
- Script loading.
- Script caching.
- DOM readiness.
- Progress indicator.
- Navigation error fallback.
- Navigation concurrency.

Make initialization idempotent.

Calling initialization twice must not produce:

- Duplicate event listeners.
- Duplicate charts.
- Duplicate requests.
- Duplicate timers.
- Duplicate DOM elements.
- Duplicate modal handlers.

### Page Initialization

Every module must have a predictable initialization strategy.

Prefer a clear module initialization and teardown pattern compatible with the existing architecture.

Page initialization must occur only after the target DOM is ready.

Avoid uncontrolled top-level DOM access.

Avoid relying on delayed setTimeout calls as the primary architecture for correctness.

If a delay is necessary, document the reason and ensure the operation cannot race or run multiple times.

### Global Functions

Audit functions referenced by:

- onclick.
- onsubmit.
- onchange.
- Inline HTML attributes.
- Dynamically generated controls.

Ensure functions exist in the expected scope and are registered reliably.

Avoid unnecessary global variables.

If existing inline handlers require global functions, explicitly expose the required functions and ensure they are initialized reliably.

### JavaScript Error Handling

Fix:

- ReferenceError.
- TypeError.
- SyntaxError.
- Unhandled Promise Rejection.
- Null DOM access.
- Undefined object access.
- Duplicate identifier.
- Missing module.
- Failed API response handling.

Do not suppress console errors simply to make the UI appear stable.

---

# PHASE 03 — UI, CSS, LAYOUT & RENDERING AUDIT

Investigate the first-navigation rendering problem across ALL modules.

## UI Consistency

Verify:

- Sidebar.
- Header.
- Page titles.
- Statistics cards.
- Tables.
- Forms.
- Modals.
- Dropdowns.
- Search bars.
- Filters.
- Pagination.
- Charts.
- Badges.
- Buttons.
- Responsive layouts.
- Dark theme.
- Typography.
- Spacing.

## Initial Render vs Refresh

For every route test:

1. Navigate from the dashboard.
2. Open the module.
3. Capture initial UI.
4. Inspect errors.
5. Inspect layout.
6. Refresh.
7. Compare.
8. Navigate away.
9. Return.
10. Compare again.

The first navigation, second navigation, refresh, and direct URL navigation must all produce consistent results.

## CSS

Investigate:

- Stylesheets missing during SPA navigation.
- CSS loaded after DOM rendering.
- Duplicate styles.
- Incorrect stylesheet ordering.
- Global CSS collisions.
- Module CSS conflicts.
- Missing styles.
- Invalid selectors.
- Responsive overflow.
- Broken width calculations.
- Flex/grid initialization issues.

Do not redesign the entire interface unnecessarily.

Preserve the existing visual identity unless a UI repair is required.

---

# PHASE 04 — BACKEND, API & DATABASE AUDIT

Audit the entire backend.

## API

For every endpoint inspect:

- HTTP method.
- Authentication.
- Permission validation.
- Request validation.
- CSRF validation.
- Input sanitization.
- Business logic.
- Database operations.
- Response structure.
- Error handling.
- Logging.

Ensure the API does not return inconsistent responses such as:

- HTML error pages to JSON clients.
- Empty responses when errors occur.
- HTTP 200 with a hidden failure.
- Incorrect status codes.
- Undefined success values.

Use consistent API response structures where practical.

## Database

Audit:

- Tables.
- Schema.
- Foreign keys.
- Indexes.
- Constraints.
- Relationships.
- Data types.
- Nullability.
- Migration history.
- Query performance.
- Transactions.

Investigate:

- Missing columns.
- Incorrect column names.
- Broken joins.
- Incorrect relationship IDs.
- Duplicate records.
- Orphan records.
- Data integrity violations.
- Incorrect aggregate calculations.
- Race conditions.
- Missing transactions.

## CRUD Verification

For every applicable entity:

- Create.
- Read.
- Update.
- Delete.
- Search.
- Filter.
- Pagination.
- Permission validation.
- Database persistence.
- Error handling.

A successful UI notification is not proof of successful database persistence.

Verify the actual stored data.

## Data Integrity

Ensure:

- Duplicate prevention.
- Referential integrity.
- Valid ownership.
- Correct user attribution.
- Correct timestamps.
- Correct status transitions.
- Consistent related records.

Do not delete production data.

Do not run destructive database operations without explicit authorization.

Use reversible migrations and backups where necessary.

---

# PHASE 05 — CRM & SALES MODULE RECOVERY

Audit and repair all modules below:

1. CRM Analysis
2. Leads
3. Uploaded Files
4. Distribution
5. Follow-up
6. Pipeline Operations
7. Sales Record
8. Properties
9. Broadcast

## Leads

Verify:

- Add Lead.
- Edit Lead.
- Delete Lead.
- Lead detail.
- Assignment.
- Status updates.
- Search.
- Filters.
- Lead source.
- Validation.
- Duplicate detection.
- Lead history.

## Uploaded Files

Verify:

- File upload.
- Multiple file uploads.
- File validation.
- File size limits.
- File types.
- Storage permissions.
- Database metadata.
- Preview.
- Download.
- Delete.
- Upload progress.
- Failure recovery.

Ensure uploaded files cannot execute as malicious scripts.

## Distribution

Verify:

- Distribution rules.
- Lead assignment.
- Employee assignment.
- Distribution logic.
- Workload balancing.
- Duplicate assignment prevention.
- Assignment history.
- Reassignment.
- Failed distribution recovery.

## Follow-up

Currently reported:

- Server error.
- Failed module requests.
- Unreliable loading.
- Actions not functioning.

Investigate the actual server-side root cause.

Verify:

- Follow-up listing.
- Create follow-up.
- Update follow-up.
- Mark complete.
- Reschedule.
- Assign.
- Reminder.
- Follow-up history.
- Lead association.
- Date validation.
- Notifications.

Do not simply hide the "The server encountered an error. Please try again later" message.

Find the actual error in the server logs and API response.

## Pipeline Operations

Verify:

- Pipeline loading.
- Stage configuration.
- Lead movement.
- Drag and drop.
- Stage transition validation.
- Assignment.
- Pipeline filtering.
- Pipeline metrics.
- Database persistence.
- Refresh synchronization.

## Sales Records

Verify:

- Create Sales Record.
- Edit Sales Record.
- Delete Sales Record.
- Property association.
- Lead association.
- Employee association.
- Deal amount.
- Status.
- Date.
- Validation.
- Duplicate prevention.
- Database persistence.

## Property Catalog

Verify:

- Add New Property.
- Edit Property.
- Delete Property.
- Property type.
- Location.
- Price.
- Brochure.
- Website link.
- Status.
- Search.
- Filtering.
- Listing statistics.

Fix the first-load rendering problem shown in the provided screenshots.

## Broadcast

Verify:

- Create campaign.
- Edit campaign.
- Recipient selection.
- Audience filtering.
- Campaign scheduling.
- Campaign status.
- Sending process.
- Delivery tracking.
- Failure logs.
- Permission restrictions.

---

# PHASE 06 — HRM & EMPLOYEE SYSTEM

Audit:

1. HRM Dashboard
2. Employees
3. Employee Profile
4. Attendance
5. Leaves
6. Payroll

## Employees

Currently reported concern:

Create Employee functionality may not work reliably.

Test:

- Create employee.
- Edit employee.
- Delete employee.
- View profile.
- Department.
- Designation.
- Salary information.
- Documents.
- Contact information.
- Employment status.
- Permissions.
- Database persistence.

## Attendance

Verify:

- Check-in.
- Check-out.
- Attendance record creation.
- Attendance editing.
- Attendance correction.
- Late status.
- Working hours.
- Breaks.
- Attendance reports.
- Monthly summaries.
- Duplicate attendance prevention.

## Leaves

Verify:

- Leave application.
- Leave types.
- Leave balance.
- Leave approval.
- Leave rejection.
- Cancellation.
- Leave history.
- Leave calculation.
- Employee permissions.

## Payroll

Verify:

- Salary calculation.
- Payroll generation.
- Salary structure.
- Allowances.
- Deductions.
- Attendance dependency.
- Leave dependency.
- Payroll approval.
- Payment status.
- Payroll history.
- Duplicate payroll prevention.

Financial calculations must be tested using controlled sample data and independently verified.

---

# PHASE 07 — FINANCE, VENDORS & TASK ENGINE

## FINANCE

Currently reported critical issues:

- Add Transaction does not work.
- Add Vendor does not work.
- Financial operations are unreliable.

Investigate the complete execution path:

UI Button
→ Form
→ JavaScript Handler
→ API Request
→ Authentication
→ Permission
→ Validation
→ Business Logic
→ Database
→ API Response
→ UI Update

Verify:

### Transactions

- Add income.
- Add expense.
- Edit transaction.
- Delete transaction.
- Category.
- Amount.
- Date.
- Reference.
- Vendor.
- Description.
- Payment method.
- Transaction status.
- Search.
- Filtering.
- Pagination.
- Financial reports.
- Balance synchronization.

### Vendors

- Create vendor.
- Edit vendor.
- Delete vendor.
- Vendor details.
- Contact details.
- Vendor association.
- Transaction linkage.
- Search.
- Validation.
- Database persistence.

Ensure vendor records are correctly linked to financial records.

Ensure financial balances are not calculated incorrectly.

Use database transactions for operations requiring multiple records.

Never allow a partial financial transaction to leave the database in an inconsistent state.

## TASK ENGINE — HIGHEST PRIORITY

Task creation is currently reported as broken.

Treat the Task module as a P1 critical business functionality.

Verify:

- Create Task.
- Task title.
- Description.
- Assigned employee.
- Created by.
- Priority.
- Deadline.
- Status.
- Related lead.
- Related property.
- Related project, if applicable.
- Task comments.
- Attachments.
- Edit Task.
- Delete Task.
- Complete Task.
- Reopen Task.
- Search.
- Filters.
- Notifications.
- Permissions.
- Employee visibility.
- Admin visibility.
- Database persistence.

Test task creation from:

- Admin Panel.
- Employee Panel.
- Related module, if task creation is supported there.

Validate all task status transitions.

Prevent duplicate task submissions.

Ensure successful task creation immediately updates the correct UI and remains available after refresh.

If task creation fails, show a useful error and log the real backend reason.

---

# PHASE 08 — INTEGRATIONS, WHATSAPP CRM & AUTOMATION

## INTEGRATION CENTER

Investigate:

- Facebook connection.
- OAuth.
- Authorization callbacks.
- API credentials.
- Token persistence.
- Token expiry.
- Connection status.
- Disconnect.
- Reconnect.
- Synchronization.
- API error responses.
- Webhooks.
- Integration logs.

Facebook Connect must not show a fake connected status.

Connection status must reflect actual provider authorization.

## WHATSAPP CRM

Reported problems:

- WhatsApp is not working correctly.
- Shared Chat is not showing.
- WhatsApp CRM is not functioning.
- Campaign functionality is broken or incomplete.

Audit:

- WhatsApp provider configuration.
- Connection status.
- API credentials.
- Webhooks.
- Incoming messages.
- Outgoing messages.
- Conversations.
- Shared chat visibility.
- Contact synchronization.
- Chat assignment.
- Employee permissions.
- Message status.
- Message delivery.
- Read status.
- Templates.
- Media.
- Campaigns.
- API error handling.
- Logs.

Shared chats must respect access rules but should appear to the correct authorized team members.

Investigate why Shared Chat is missing.

Do not fabricate conversations or messages.

Do not simulate a provider connection.

If external credentials or provider approvals are missing, clearly identify what is missing and complete all local functionality that can safely be implemented and tested.

## WHATSAPP CAMPAIGNS

Verify:

- Add Campaign.
- Campaign form.
- Campaign validation.
- Audience.
- Contacts.
- Message templates.
- Scheduling.
- Sending.
- Status.
- Delivery logs.
- Retry.
- Failure handling.
- Rate limits.
- Provider restrictions.

## AUTOMATION WORKFLOWS

Reported problem:

Automation Workflow is not functioning properly and its UI is displaying incorrectly.

Verify:

- Create workflow.
- Edit workflow.
- Save workflow.
- Publish workflow.
- Disable workflow.
- Trigger.
- Conditions.
- Actions.
- Trigger validation.
- Workflow execution.
- Execution history.
- Logs.
- Retry.
- Error handling.
- Loop prevention.
- Duplicate execution prevention.
- UI layout.
- Workflow state persistence.

A saved workflow must actually execute according to its configured business logic.

Do not treat a visually saved workflow as a successful workflow.

---

# PHASE 09 — SETTINGS, SECURITY, SESSIONS & THREE PANELS

## SETTINGS

Reported problems:

- Save All Settings does not work.
- Sync does not work.
- Health Check does not work.
- Settings are unreliable.

Verify:

### Save All Settings

- Form validation.
- Dirty state.
- Save button.
- API requests.
- Partial failures.
- Successful persistence.
- Reload persistence.
- Concurrent update handling.

Ensure all settings are actually saved to the intended backend storage.

### Sync

Determine exactly what synchronization is expected to do.

Verify:

- Sync initiation.
- Data source.
- API response.
- Synchronization status.
- Last sync.
- Failed sync.
- Retry.
- Duplicate prevention.
- Logging.

### Health Check

Implement or repair health checks for the actual system components.

Where supported, check:

- Backend.
- Database.
- API.
- Session system.
- Storage.
- External integrations.
- Queue workers.
- Webhooks.

Health check must report actual state, not a hardcoded success message.

## SESSION MANAGEMENT

Verify:

- Login.
- Logout.
- Session expiry.
- Session regeneration.
- Session invalidation.
- Session storage.
- Multi-session behavior.
- Role changes.
- CSRF protection.
- Authentication consistency across SPA navigation.
- Expired session API responses.

## ADMIN PANEL

Verify:

- Access to authorized administrative modules.
- All admin actions.
- Permissions.
- Data management.
- User management.
- Settings.
- System administration.
- Financial operations.
- Logs.
- Navigation.
- Security.

## EMPLOYEE PANEL

Verify:

- Employee authentication.
- Employee dashboard.
- Profile.
- Tasks.
- Attendance.
- Leaves.
- Payroll visibility.
- Assigned leads.
- Assigned properties, where authorized.
- Shared chats, where authorized.
- Notifications.

Employee users must not be able to access restricted administrative endpoints by manually calling APIs.

## DEVELOPER PANEL

Verify:

- API health.
- System diagnostics.
- Error logs.
- Runtime status.
- Database diagnostics.
- Integration diagnostics.
- Queue status, if present.
- Performance information.
- Technical error reporting.

Developer functionality must not expose secrets or unrestricted production data to unauthorized users.

---

# PHASE 10 — PERFORMANCE, SCALABILITY, LOAD TESTING & REGRESSION

Do not guess the capacity of the application.

Measure it.

## 1. API INVENTORY

Create an inventory of all API endpoints.

For each endpoint document:

- Endpoint.
- Method.
- Module.
- Authentication requirement.
- Expected request.
- Expected response.
- Database dependencies.
- Average response time.
- Error rate.
- Rate-limit behavior.
- Criticality.

## 2. DATABASE PERFORMANCE

Investigate:

- Slow queries.
- Missing indexes.
- Incorrect indexes.
- N+1 queries.
- Unnecessary SELECT *.
- Excessive database calls.
- Expensive aggregations.
- Duplicate queries.
- Lock contention.
- Connection usage.

Optimize only after measuring.

## 3. FRONTEND PERFORMANCE

Investigate:

- Excessive requests.
- Duplicate requests.
- Repeated script execution.
- Memory leaks.
- Duplicate event listeners.
- Chart instances.
- Large DOM trees.
- Excessive rendering.
- Slow navigation.
- Large files.
- Unnecessary assets.

## 4. LOAD TESTING

Create a controlled load-testing strategy.

Test progressively:

- 1 concurrent user.
- 5 concurrent users.
- 10 concurrent users.
- 25 concurrent users.
- 50 concurrent users.
- 100 concurrent users.
- Higher concurrency only if the infrastructure and environment safely support it.

These are test targets, not assumptions that the server can support them.

Measure:

- Requests per second.
- Response time.
- Median latency.
- P95 latency.
- P99 latency.
- Error rate.
- CPU.
- Memory.
- Database load.
- Connections.
- Timeout rate.
- Throughput.

Do not overload a production server.

Use staging, a test environment, or a controlled environment with explicit safety limits.

## 5. STRESS TESTING

Determine:

- At what concurrency performance begins to degrade?
- Which endpoint becomes the bottleneck?
- Does the database saturate?
- Does PHP worker capacity become exhausted?
- Does memory usage increase continuously?
- Do requests begin timing out?
- Does the system recover after load is removed?

## 6. SOAK TEST

Run a longer-duration controlled test.

Investigate:

- Memory leaks.
- Resource leaks.
- Session problems.
- Connection accumulation.
- Duplicate jobs.
- Unbounded logs.
- Timer accumulation.
- Queue backlog.

## 7. CAPACITY REPORT

Report the measured capacity of the actual tested environment.

Do not say:

"The system can handle 10,000 users."

Unless such capacity has actually been tested and supported by the measured infrastructure.

Report separately:

- Concurrent users tested.
- Requests per second achieved.
- Stable operating range.
- P95 latency.
- P99 latency.
- Error rate.
- Bottleneck.
- Infrastructure specifications.
- Recommended production configuration.
- Estimated scaling requirements.

Distinguish concurrent users from requests per second.

---

# MANDATORY BUTTON & ACTION AUDIT

Every button, action, link, form, dropdown, toggle, and interactive control must be inventoried.

Do not assume buttons work because they look clickable.

Create an automated or manually verified inventory with the following fields:

| Field | Required |
|---|---|
| Module | Yes |
| Page | Yes |
| Button/Action | Yes |
| Action type | Yes |
| Handler | Yes |
| API endpoint | If applicable |
| Database operation | If applicable |
| Expected result | Yes |
| Actual result | Yes |
| Status | Yes |
| Error | If any |

Classify buttons as:

- Working.
- Broken.
- Partially working.
- UI only.
- Not implemented.
- Blocked by external credentials.
- Requires manual verification.

Pay special attention to:

- Add.
- Create.
- Save.
- Save All.
- Edit.
- Delete.
- Upload.
- Download.
- Connect.
- Disconnect.
- Sync.
- Health Check.
- Assign.
- Send.
- Approve.
- Reject.
- Complete.
- Search.
- Filters.
- Export.
- Import.

If a button is not implemented, do not pretend it works.

Implement the missing function if it is within the existing intended functionality.

---

# FRONTEND-BACKEND-DATABASE SYNCHRONIZATION

For every important business action, trace the complete flow.

Example:

Create Employee:

1. Button is visible.
2. Button click is registered.
3. Form opens.
4. Form validation runs.
5. Data is submitted.
6. Request reaches the correct endpoint.
7. Authentication succeeds.
8. Permission check succeeds.
9. Backend validation succeeds.
10. Business logic executes.
11. Database record is created.
12. API returns the correct result.
13. Frontend handles the response.
14. UI updates.
15. Employee appears in the list.
16. Refresh still shows the employee.
17. No duplicate record exists.
18. Logs are correct.

Apply this same end-to-end verification to:

- Employee.
- Lead.
- Task.
- Transaction.
- Vendor.
- Property.
- Sales Record.
- Leave.
- Attendance.
- Campaign.
- Follow-up.
- Workflow.
- Integration.

---

# SECURITY AUDIT

Verify:

- Authentication.
- Authorization.
- Role-based access control.
- CSRF.
- SQL injection prevention.
- XSS prevention.
- File upload security.
- Session security.
- Sensitive data exposure.
- Secrets management.
- API abuse.
- Rate limiting.
- Password handling.
- Input validation.
- Output escaping.
- Error information disclosure.

Do not expose:

- API keys.
- OAuth secrets.
- Database credentials.
- Session tokens.
- WhatsApp credentials.
- Private employee data.
- Sensitive financial information.

Do not weaken security to make buttons work.

---

# TESTING REQUIREMENTS

## Unit Tests

Where the project supports them, test:

- Business logic.
- Calculations.
- Validation.
- Permission logic.
- Status transitions.

## Integration Tests

Test:

- API.
- Database.
- Authentication.
- CRUD operations.
- Module relationships.
- Integrations.

## Browser Tests

Use browser automation if available.

Test:

- Initial page load.
- SPA navigation.
- Refresh.
- Back.
- Forward.
- Modal.
- Forms.
- Buttons.
- Error states.
- Responsive layouts.

## Regression Tests

Every repaired critical bug must receive a regression test whenever practical.

A fix in one module must not break another module.

## Critical End-to-End Workflows

Test these complete workflows:

### Workflow 1 — Lead to Sales

Create Lead
→ Assign Lead
→ Follow-up
→ Pipeline Movement
→ Property Association
→ Sales Record
→ Verify Database

### Workflow 2 — Employee

Create Employee
→ Assign Permissions
→ Attendance
→ Leave
→ Task Assignment
→ Employee Panel Verification

### Workflow 3 — Finance

Create Vendor
→ Add Transaction
→ Link Vendor
→ Verify Ledger
→ Verify Balance
→ Reload
→ Confirm Persistence

### Workflow 4 — Task Management

Create Task
→ Assign Employee
→ Set Priority
→ Set Deadline
→ Update Status
→ Complete Task
→ Verify History

### Workflow 5 — WhatsApp CRM

Verify Connection
→ Load Conversations
→ Verify Shared Chat
→ Assign Chat
→ Send Message, if credentials are available
→ Verify Message Status
→ Verify Logs

### Workflow 6 — Automation

Create Workflow
→ Configure Trigger
→ Configure Condition
→ Configure Action
→ Save
→ Publish
→ Execute
→ Verify Result
→ Verify Logs

### Workflow 7 — Settings

Change Settings
→ Save All
→ Reload
→ Verify Persistence
→ Run Sync
→ Run Health Check
→ Verify Actual Results

---

# STRICT IMPLEMENTATION RULES

1. Inspect the existing code before modifying it.
2. Do not blindly replace files.
3. Do not rewrite the entire project.
4. Do not create duplicate API endpoints unnecessarily.
5. Do not create duplicate database tables unnecessarily.
6. Preserve existing business logic unless it is proven incorrect.
7. Preserve the existing visual design where possible.
8. Never fabricate API success responses.
9. Never fabricate database persistence.
10. Never fake external integration connections.
11. Do not suppress errors without fixing their root cause.
12. Do not silently ignore failed requests.
13. Do not remove security protections.
14. Do not delete production data.
15. Do not use destructive database migrations without approval.
16. Do not introduce breaking changes without identifying their impact.
17. Keep changes focused and maintainable.
18. Use consistent error handling.
19. Use proper transactions for multi-step database operations.
20. Add regression tests for critical bugs.
21. Verify all modified files.
22. Verify all modules affected by shared code changes.
23. Do not claim a test passed unless it actually ran.
24. Do not claim a button works unless it was actually tested.
25. Do not claim scalability numbers without measurements.

---

# PHASE EXECUTION PROTOCOL

Execute this project in 10 phases.

For EACH phase:

1. Inspect the relevant code.
2. Establish the current behavior.
3. Identify the root cause.
4. List files that need modification.
5. Explain the proposed fix briefly.
6. Implement the fix.
7. Run relevant tests.
8. Verify the actual behavior.
9. Check for regressions.
10. Record the results.
11. Move to the next phase only when the phase is sufficiently verified.

Do not merely generate a plan and stop.

Actually perform the available repository changes.

If an environment limitation prevents a change or test, clearly report it and continue with work that can be safely completed.

---

# PHASE COMPLETION CRITERIA

A phase is not complete simply because code has been edited.

It must have:

- Root cause identified.
- Fix implemented.
- Files documented.
- Relevant tests executed.
- Results documented.
- Remaining issues identified.
- Regression risk assessed.

Use the following status:

- PASS — Verified working.
- FAIL — Tested and still broken.
- PARTIAL — Some functionality verified.
- BLOCKED — Cannot verify due to missing access, credentials, infrastructure, or environment.

---

# FINAL DELIVERABLES

At completion, create a comprehensive report.

## 1. Executive Summary

Describe:

- Original state.
- Critical issues.
- Root causes.
- Changes implemented.
- Final system condition.

## 2. Architecture Report

Document:

- Frontend.
- SPA runtime.
- JavaScript execution.
- Backend.
- APIs.
- Database.
- Integrations.
- Authentication.
- Sessions.

## 3. Bug Fix Report

For every bug:

- Bug ID.
- Module.
- Severity.
- Root cause.
- Files changed.
- Fix.
- Test.
- Status.

## 4. Module Health Matrix

Include every module.

| Module | UI | API | Database | Buttons | Business Logic | Status |
|---|---|---|---|---|---|

## 5. Button Audit Report

List every audited button and action.

Identify:

- Working buttons.
- Broken buttons.
- Missing functions.
- Unimplemented functionality.
- Blocked functionality.

## 6. API Report

Include:

- Total endpoints discovered.
- Endpoints tested.
- Endpoints passing.
- Endpoints failing.
- Response-time measurements.
- Security findings.

## 7. Database Report

Include:

- Tables.
- Relationships.
- Issues found.
- Fixes.
- Indexes.
- Query improvements.
- Integrity verification.

## 8. Security Report

Include:

- Vulnerabilities found.
- Severity.
- Fixes.
- Remaining risks.

## 9. Performance Report

Include measured:

- Response times.
- P50.
- P95.
- P99.
- Requests per second.
- Concurrent users tested.
- Error rates.
- Memory usage.
- CPU usage.
- Database bottlenecks.

## 10. Scalability Assessment

Report:

- Tested concurrency.
- Sustainable capacity under the tested conditions.
- Bottlenecks.
- Scaling recommendations.
- Infrastructure limitations.

## 11. Regression Test Report

Document:

- Test cases.
- Passed.
- Failed.
- Blocked.
- Untested.

## 12. Remaining Work

Clearly identify any issues that cannot be fixed or verified because of:

- Missing credentials.
- External API access.
- Hosting limitations.
- Database access.
- Missing dependencies.
- Production environment restrictions.

---

# FINAL SUCCESS CRITERIA

The project will be considered recovered only when:

- Every module loads correctly on first navigation.
- Refresh is no longer required to repair UI rendering.
- SPA navigation works consistently.
- No critical JavaScript runtime errors remain.
- Critical buttons execute their intended actions.
- Forms submit correctly.
- CRUD operations persist to the database.
- Backend and frontend remain synchronized.
- Task creation works.
- Finance transactions work.
- Vendors can be created.
- Employees can be created.
- Leads work.
- Follow-ups work.
- Properties work.
- Sales records work.
- Settings save successfully.
- Sync functions correctly.
- Health checks report actual system status.
- WhatsApp CRM works to the extent supported by configured credentials.
- Shared Chat is visible to authorized users.
- Facebook connection works when provider configuration is valid.
- Automation workflows can be saved and executed.
- Admin permissions work.
- Employee permissions work.
- Developer diagnostics work.
- No major security issues remain unaddressed.
- Critical workflows pass end-to-end testing.
- Performance has been measured.
- Scalability bottlenecks are documented.
- All remaining limitations are explicitly documented.

---

# START NOW

Begin with PHASE 01.

Inspect the repository and identify the architecture and actual root causes.

Do not stop after generating a checklist.

Proceed phase by phase, repair the code, execute the tests, and maintain a running recovery report.

The goal is not to make the dashboard look fixed.

The goal is to make the entire Etromo platform function correctly, reliably, securely, and consistently in real-world usage.
