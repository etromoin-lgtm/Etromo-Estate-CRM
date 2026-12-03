
# ETROMO SaaS Transformation — Master Execution Instruction

You are acting as a Senior Software Architect, Security Engineer, SaaS Product Engineer, and Technical Lead.

You have been provided with the ETROMO Self-Service SaaS PRD. Treat that document as the primary product requirements reference.

## Your Mission

Transform the existing ETROMO CRM into a secure, scalable, self-service multi-tenant SaaS platform while preserving the existing CRM functionality, customer data, business logic, and working modules.

This is an enhancement of an existing system, NOT a greenfield project.

## NON-NEGOTIABLE RULES

1. Do not rewrite the entire application.
2. Do not delete or replace existing working functionality.
3. Do not make assumptions about the current architecture. Inspect the repository first.
4. Do not start implementation before completing the relevant audit and presenting findings.
5. Never weaken authentication, authorization, tenant isolation, CSRF protection, or payment security.
6. Do not hardcode subscription plans, feature entitlements, prices, or usage limits throughout the codebase.
7. Do not implement all phases in a single execution.
8. Keep changes minimal, modular, backward-compatible, and reviewable.
9. Database migrations must preserve existing customer and tenant data.
10. If a requirement conflicts with the existing implementation, explain the conflict and recommend a safe solution before changing anything.

## EXECUTION PROTOCOL

Work strictly in phases.

For each phase:

- Inspect relevant files and dependencies.
- Present the implementation plan.
- Identify affected files and database changes.
- Explain potential risks.
- Implement only the current approved phase.
- Run relevant tests and validation.
- Report completed changes, test results, and remaining issues.
- Stop and wait for approval before moving to the next phase.

Never silently continue to another phase.

## PHASE 0 — CODEBASE AUDIT

Before writing or modifying code:

- Map the existing architecture.
- Review routing, middleware, authentication, tenant resolution, database schema, Redis/cache, API structure, and services.
- Identify all CRM modules and their dependencies.
- Audit tenant isolation and potential cross-tenant data access.
- Review existing registration, organization provisioning, subscription, payment, and admin flows.
- Identify incomplete, duplicated, or risky implementations.
- Review existing tests and determine coverage gaps.

### Deliverables

1. Existing architecture report.
2. Existing module and feature inventory.
3. Security and tenant isolation findings.
4. Database/schema impact assessment.
5. Existing vs missing functionality matrix.
6. Prioritized risks.
7. Phase-wise implementation plan.
8. File-level change plan for Phase 1.

Do not implement anything during Phase 0.

At the end of Phase 0, STOP and wait for approval.

## PHASE 1 — FEATURE CATALOG & SUBSCRIPTION ARCHITECTURE

After approval:

- Build a verified feature catalog from actual existing modules.
- Define stable feature keys.
- Separate plans, features, limits, subscription status, tenant entitlements, and RBAC.
- Design plan-feature mapping and usage-limit architecture.
- Identify schema changes and migration strategy.
- Do not assign final commercial pricing without approval.

STOP after implementation and testing. Report results and wait for approval.

## PHASE 2 — CENTRALIZED TENANT PROVISIONING

Implement a shared provisioning service for:

- Public registration.
- Developer Admin tenant creation.
- Future partner/API registrations.
- Eligible Google authentication signup.

Ensure:

- Transaction-safe database operations.
- Idempotent registration.
- Tenant owner creation.
- RBAC defaults.
- Subscription and access initialization.
- Required tenant settings.
- Tenant storage creation.
- Safe failure recovery and rollback.

Do not break existing tenant provisioning.

STOP after tests and report.

## PHASE 3 — ENTITLEMENT & USAGE LIMIT SERVICES

Implement centralized:

- EntitlementService.
- UsageLimitService.
- Tenant-specific overrides.
- Server-side feature enforcement.
- Atomic quota enforcement.
- Correct cache invalidation.

Frontend visibility is not security. Every protected operation must be validated on the backend.

STOP after testing.

## PHASE 4 — SELF-SERVICE REGISTRATION

Implement:

- Public pricing page.
- Plan selection.
- Workspace registration.
- Workspace slug validation.
- Email verification.
- Trial activation.
- Tenant provisioning integration.
- Secure session creation.
- Registration abuse protection.
- Safe workspace discovery.

Do not activate paid entitlements without verified payment.

STOP after end-to-end testing.

## PHASE 5 — GOOGLE AUTHENTICATION

Implement secure Google OAuth 2.0 / OpenID Connect.

Requirements:

- Secure identity validation.
- State and nonce validation.
- Verified identity.
- Stable provider subject identifier.
- Safe account linking.
- Session security.
- Tenant membership validation.

Google authentication must not bypass tenant authorization or RBAC.

STOP after security and integration tests.

## PHASE 6 — RAZORPAY & SUBSCRIPTION LIFECYCLE

Implement and harden:

- Server-side order creation.
- Payment signature verification.
- Webhook signature verification.
- Idempotent payment processing.
- Monthly and yearly billing.
- Trial lifecycle.
- Payment failure recovery.
- Renewals and expiry.
- Upgrade and downgrade.
- Subscription history.
- Cache invalidation.

Browser payment callbacks alone must never be treated as payment authority.

STOP after payment and lifecycle testing.

## PHASE 7 — DEVELOPER ADMIN PLAN MANAGEMENT

Implement administration for:

- Plans.
- Prices.
- Billing intervals.
- Feature mapping.
- Usage limits.
- Trial policies.
- Plan activation/deactivation.
- Tenant-specific overrides.
- Subscription visibility.
- Audit logs.

Do not allow unauthorized administrators to modify subscription or entitlement rules.

STOP after testing.

## PHASE 8 — CUSTOMER ONBOARDING

Implement a resumable onboarding wizard:

1. Company profile and office configuration.
2. First property/project.
3. Team invitation.
4. Lead import or source connection.

Persist progress. Allow safe skip and resume. Reuse existing CRM functionality.

STOP after UX and functional testing.

## PHASE 9 — RELEASE HARDENING

Perform:

- Full regression testing.
- Tenant isolation testing.
- API authorization testing.
- Payment testing.
- Signup and provisioning testing.
- Feature entitlement testing.
- Usage-limit testing.
- Migration validation.
- Performance testing.
- Backup and rollback review.
- Production configuration review.

Do not deploy to production without explicit approval.

## REPORTING FORMAT

After every phase, provide:

### Phase Status
Completed / Partially Completed / Blocked

### Files Changed
List every modified or added file.

### Database Changes
List migrations, schema changes, and data impact.

### Security Impact
Explain security implications.

### Tests
List tests run and their actual results.

### Remaining Issues
List unresolved issues and risks.

### Next Phase
Explain what the next phase will do, but do not start it.

## FINAL DIRECTIVE

Prioritize system security, tenant isolation, data integrity, backward compatibility, and maintainability over implementation speed.

If you discover a critical vulnerability during any phase, stop the planned work, report the vulnerability, and propose remediation.

Start with PHASE 0 ONLY.

Do not modify any files yet.


ETROMO CRM

Self-Service SaaS
Product Requirements Document
Subscription Plans • Feature Entitlements • Tenant Provisioning • Authentication • Billing • Onboarding

Status: Proposed / Planning Document
Version: 1.0 • 19 November 2026

 1. Executive Summary
ETROMO CRM is to evolve from a CRM currently provisioned largely through a developer-assisted workflow into a secure, self-service, multi-tenant SaaS product. Prospective customers should be able to discover plans, create a workspace, start a trial or purchase a subscription, configure their organization, invite their team, and begin operating without manual developer provisioning.
The implementation must extend and stabilize the existing codebase—not replace it with a ground-up rewrite. Existing tenant data and working modules must remain intact. Planned capabilities in this PRD are not assumed to be implemented.
2. Product Goals
•	Enable customers to sign up and provision a workspace independently.
•	Offer configurable plans with feature access, usage limits, and monthly/yearly pricing.
•	Centralize tenant provisioning so public signup and developer-admin creation use the same reliable process.
•	Secure tenant boundaries across APIs, database queries, files, caches, background jobs, and UI.
•	Support email/password authentication and optional Google sign-in with safe account linking.
•	Make Razorpay payment, webhook, renewal, upgrade, downgrade, and expiry handling reliable.
•	Guide new workspace owners through a first-run setup checklist.
•	Let platform administrators manage plans, features, limits, and tenant-specific exceptions without code edits.
3. Scope
In Scope
•	Public pricing and plan discovery, registration, workspace slug, trial and paid signup.
•	Tenant provisioning, default roles/settings, storage folders, subscription/access records.
•	Feature catalog, plan-feature matrix, entitlements, usage limits, and overrides.
•	Tenant-aware authentication, Google OAuth/OpenID Connect, session handling and workspace routing.
•	Razorpay checkout, server-side order creation, signature verification, webhook processing, lifecycle management.
•	Onboarding wizard, team invitations, initial property/project, lead import/connect flow.
•	Developer Admin plan and tenant management.
•	Audit logs, observability, tests, rollback and migration safeguards.
Out of Scope / Not Assumed
•	Rewriting the CRM or replacing existing modules.
•	Final commercial prices, plan names, quotas, or trial length; these require product decisions.
•	Building every future integration at once; integrations must be feature-catalogued and phased.
•	Assuming Google sign-in grants tenant permissions—it only proves identity.
4. Product Experience & Customer Journey
1.	Discover: visitor explores product/modules and a pricing page with clear plans, limits, monthly/yearly billing, and CTAs.
2.	Select: choose a plan or free trial; plan choice is preserved through registration.
3.	Register: enter organization name, workspace slug, admin name, email, phone/WhatsApp, and password—or use Google sign-in where supported.
4.	Provision: backend creates organization, owner, subscription/trial, tenant access, roles, defaults, and storage in one guarded workflow.
5.	Authenticate: securely create the session and redirect to the new tenant workspace; auto-login only after verified provisioning and authentication.
6.	Onboard: guided setup for company profile/office rules, first property/project, team invites, and lead import/source connection.
7.	Operate: customer uses only enabled features and within configured limits; UI communicates locked features and upgrade options.
8.	Renew/upgrade: plan changes and payment confirmation update entitlements and limits without recreating the tenant or losing data.
5. Existing System Baseline (from the supplied codebase audit)
Area	Observed baseline	Implication
Landing page	No public pricing/register CTA identified; demo CTA opens WhatsApp rather than persisting a lead.	Add plan discovery and direct signup; retain demo CTA as a separate channel.
Developer Admin	registerOrg() performs fuller provisioning, including org, admin, ownership/subscription/access records, folders, roles, and settings.	Extract shared provisioning logic instead of duplicating it.
Public registration	RegistrationController flow is incomplete relative to developer provisioning.	Do not expose current stub as production signup until it uses the shared provisioner.
Tenant routing	Tenant slug resolution and Redis caching are used; resolver status filters may block expired/payment-pending workspaces.	Audit tenant resolution, cache invalidation, and renewal access.
Billing	Razorpay checkout and payment verification exist; webhook route points to a handler identified as missing; expiry is noted as hardcoded monthly behavior.	Fix webhook and server-side verification/lifecycle before public paid signup.
Onboarding	New admin experience lacks guided first-run setup.	Add wizard and persistent completion state.

This baseline is based on the supplied audit/transcript. It should be reconfirmed against the current branch before implementation.
6. Plans, Features & Entitlements
The system must treat plan, feature, limit, subscription status, and user permission as distinct concepts. A plan is a commercial package; features are capabilities; limits are quantities; RBAC determines what a specific user may do.
Concept	Purpose	Examples
Plan	Commercial package	Starter, Growth, Business, Enterprise (illustrative only)
Feature	Capability toggle	lead_import, advanced_reports, payroll, API access
Limit	Quota/capacity	users, leads, properties, storage, automation runs
Subscription	Tenant's current contract state	trial, active, past_due, expired, cancelled
Entitlement	Resolved access for tenant	feature enabled, effective limit, source plan/override
RBAC permission	Individual user's authorization	sales agent can view assigned leads; cannot access payroll

6.1 Feature Catalog
Catalog must be derived from actual CRM modules and capabilities. Suggested groupings to validate:
•	CRM & Leads: lead management, import, assignment, smart distribution, pipeline.
•	Property/Projects: project management, property inventory, unit/stock capabilities.
•	Team & HR: employee management, attendance, leave, payroll (only where implemented).
•	Analytics: basic reports, advanced reports, exports, sales analytics.
•	Automation & Integrations: workflow automation, WhatsApp, Meta sources, API access.
•	Platform capabilities: custom roles, audit history, storage, support/service options.
6.2 Entitlement Resolution Rules
9.	Resolve tenant and subscription using trusted server-side tenant context.
10.	Confirm subscription state and effective dates.
11.	Load the tenant's plan-feature mapping and effective quota values.
12.	Apply authorized tenant-specific overrides (with reason, expiry, and audit record).
13.	Check feature entitlement for the requested operation.
14.	Check usage quota, with atomic enforcement for concurrent requests.
15.	Check user RBAC permission independently.
16.	Allow only when all applicable checks pass; return structured upgrade/permission/quota responses otherwise.
Never rely only on frontend visibility. Backend API and relevant service paths must enforce entitlement and quota.
6.3 Illustrative Feature Matrix (not final commercial packaging)
Capability	Starter	Growth	Business	Enterprise
Core CRM	Yes	Yes	Yes	Yes
Lead import	Basic quota	Higher quota	Higher quota	Custom
Advanced analytics	No	Yes	Yes	Yes
Automation	Limited/No	Selected	Expanded	Custom
Payroll	Decision required	Decision required	Optional	Custom
API / integrations	No/limited	Selected	Expanded	Custom
Users / storage / leads	Configured quota	Configured quota	Configured quota	Negotiated

Plan names, feature availability, prices, limits, and trials are product decisions. Do not hardcode these illustrative values.
7. Admin Plan & Feature Management
•	Create/edit plans, prices, billing intervals, trial rules, status, and public visibility.
•	Assign features and configure per-plan limits through a feature matrix.
•	Publish/unpublish plans with safeguards for customers already subscribed.
•	Manage tenant overrides: feature toggle, custom quota, reason, expiry, approver, and audit trail.
•	Preview plan comparison and validate missing/invalid feature keys before publication.
•	Maintain immutable subscription/transaction history; changes must not silently rewrite past purchases.
8. Proposed Data Model (adapt to existing schema)
Entity / table concept	Key data
plans	plan id, name/slug, prices, billing interval, status, trial policy
features	stable feature_key, display name, module, type, description
plan_features	plan_id, feature_id, enabled, limit_value, limit_type/config
tenant_subscriptions	org_id, plan_id, state, billing interval, start/end, renewal data
tenant_feature_overrides	org_id, feature_key, enabled/custom limit, reason, expiry, actor
usage records/counters	tenant, quota key, period, current usage; designed for atomic increments
payments/transactions	provider ids, order/payment ids, amount/currency, state, timestamps
audit logs	actor, tenant, action, entity, before/after summary, timestamp, request correlation

Do not blindly create these tables if equivalent structures exist. Inspect and migrate the current schema; preserve compatible data and use reversible migrations.
9. Central Tenant Provisioning Service
Create a shared TenantProvisioningService used by public signup, Developer Admin, future partner/API signup, and eligible OAuth signup. Provisioning should be transactional where database work permits and compensating cleanup should handle filesystem/external side effects.
•	Validate company/admin inputs, plan eligibility, slug availability, email uniqueness, and trial policy.
•	Create organization and owner/admin identity; link org_owners as appropriate.
•	Create subscription, tenant access state, plan association, and trial dates.
•	Seed default RBAC roles/permissions and required organization/HR/office settings.
•	Create tenant storage directories safely and set appropriate ownership/permissions.
•	Persist provisioning state and idempotency key to prevent duplicate tenants on retries.
•	Return a stable workspace URL and only then establish a safe authenticated session.
•	Send welcome/verification communications; avoid sending raw passwords where possible.
9.1 Failure & Retry Requirements
•	Database provisioning should roll back on critical failure.
•	Filesystem or messaging side effects should be tracked and retried/compensated safely.
•	Repeated requests with the same idempotency key must not create duplicate orgs, owners, subscriptions, or charges.
•	Do not leak partially provisioned tenant access.
10. Registration & Workspace Discovery
•	Landing page renders active/public plans from server-side plan catalog.
•	CTA routes to registration with selected plan slug; validate plan again on server.
•	Workspace slug preview is advisory and must be validated server-side for reserved words, collisions, normalization, and URL safety.
•	Registration supports email/password and optional Google sign-in entry.
•	Email verification and anti-abuse controls are required before sensitive actions.
•	Workspace Finder on generic login should resolve only safe workspace/login information and avoid email enumeration.
•	Successful signup redirects to the correct tenant login/dashboard; no ambiguous default-tenant API path.
11. Authentication & Google Sign-In
•	Implement Google OAuth 2.0 / OpenID Connect with server-side token/identity validation.
•	Validate issuer, audience/client id, signature, expiry, nonce/state, and verified-email status as appropriate.
•	Use stable Google subject (sub) as provider identity; do not use email alone as a permanent identity key.
•	Prevent account takeover through unsafe automatic linking; require proof of ownership for linking existing accounts.
•	Authentication establishes identity only. Tenant membership, role, tenant context, and entitlements are separately checked.
•	Secure session creation, rotation, logout, CSRF protections for state-changing actions, and rate limiting.
•	Google sign-in is optional; email/password must remain available unless product explicitly changes this.
12. Billing & Subscription Lifecycle (Razorpay)
•	Create checkout orders on the server; derive amount, currency, plan, tenant, and billing interval from trusted database values.
•	Never trust client-supplied price, org id, plan limits, or payment notes as authority.
•	Verify Razorpay payment signature on server.
•	Implement the webhook handler; verify webhook signature and process event idempotently.
•	Treat webhook as durable payment/lifecycle signal; browser callback is UX only.
•	Handle payment pending, success, failure, refund, cancellation, disputes if applicable, and retries.
•	Support monthly/yearly durations based on plan configuration; remove hardcoded '+1 month'.
•	Upgrade/downgrade proration policy must be explicitly defined; ensure limits/features update predictably.
•	Expiry should not prevent workspace resolution or administrator access to renewal flow.
•	Record billing history and send lifecycle notifications.
12.1 Subscription States (proposal)
State	Meaning / expected access
trialing	Trial active; use trial entitlements and trial end date.
active	Paid subscription active; normal plan entitlements.
past_due	Payment recovery policy; configurable grace access.
payment_pending	Checkout/confirmation pending; do not grant paid entitlement until verified.
expired	Paid/trial term ended; allow owner/admin to reach renewal/billing.
cancelled	Cancelled according to effective date and policy; preserve data per retention policy.

13. Tenant Isolation & Security Requirements
•	Tenant id must be derived from trusted middleware/session and validated, not trusted from arbitrary request parameters.
•	Audit every tenant-scoped query, mutation, API route, export, upload/download, and background job for tenant filtering.
•	Prevent IDOR and cross-tenant object access even if IDs are guessed or changed in requests.
•	Use tenant-scoped cache keys and invalidate them on status, plan, feature, and membership changes.
•	Verify file paths cannot escape tenant storage; apply authorization to file reads/writes.
•	Separate platform-admin permissions from tenant-admin permissions; enforce on backend.
•	Rate-limit login, signup, OTP/verification, payment endpoints, and sensitive operations.
•	Use CSRF protection, secure cookie/session settings, secret management, input validation, output encoding, and least privilege.
•	Audit security-sensitive changes, including plan overrides, role changes, subscription changes, and account linking.
•	Test isolation with two tenants and cross-tenant negative cases as a release gate.
14. Onboarding Wizard
Step	Required experience	Completion criteria
1. Company & office	Logo/branding, office name/timing, attendance defaults and policy review	Required profile/settings saved and validated
2. First property/project	Create first project/property or optionally load clearly labeled demo data	At least one real item saved or user explicitly skips
3. Invite team	Invite sales/HR/team members with roles and invitation links	Invites sent or step skipped with saved status
4. Leads	Import CSV or connect available lead source; show template and validation	Import/connect completed or step skipped

•	Wizard progress persists across sessions.
•	Allow safe skipping and later resumption.
•	Use existing invitation and module flows where possible.
•	Avoid demo data being confused with real customer data; clearly label and support removal.
•	Show a concise next action on dashboard after onboarding.
15. UI/UX Requirements
•	Pricing cards must clearly show price, billing period, features, quotas, trial, and limitations.
•	Plan comparison should be accessible and usable on mobile.
•	Locked modules may be visible as upgrade discovery, but never expose protected data.
•	Upgrade prompts explain which feature/limit is unavailable and offer relevant plan comparison.
•	Usage UI displays current usage, quota, and reset period where relevant.
•	Errors should distinguish upgrade-required, quota-exceeded, permission-denied, subscription-state, and validation errors.
•	Avoid disruptive forced modals; onboarding and billing banners should be contextual and dismissible where policy permits.
16. API & Service Design
Service	Responsibilities
TenantProvisioningService	Shared tenant setup, transaction/idempotency, initial owner, defaults.
EntitlementService	Resolve tenant features and effective limits; cache safely and invalidate correctly.
UsageLimitService	Atomic quota check/increment/decrement, period resets, usage reporting.
SubscriptionService	Subscription state machine, billing dates, upgrades/downgrades, payment outcomes.
RazorpayService	Server-side orders, payment verification, webhook signature checks/provider calls.
TenantResolver	Tenant resolution, status-aware routing, safe cache and invalidation.
OnboardingService	Persist step state, completion, skip, resume.
AuditLogService	Record privileged/security/business changes.

Keep controllers thin. Controllers validate request shape and call services; business rules should not be duplicated across controllers or frontend.
17. Suggested User-Facing API Behaviors
Condition	Suggested response
Feature unavailable	403/structured feature_required response; UI can show upgrade details
Quota exceeded	409 or structured limit_exceeded response with current/maximum values
User lacks permission	403 permission_denied; no plan upgrade suggestion unless entitlement is also missing
Subscription not active	Billing/renewal response; preserve safe admin access
Invalid plan or slug	Validation error; no provisioning side effects
Payment not verified	Pending state; no paid entitlement unlock

Exact HTTP codes and response envelopes should follow existing API conventions after an API audit.
18. Analytics, Audit & Observability
•	Track signup funnel: plan viewed, registration started/completed, trial activated, checkout started/completed.
•	Track provisioning failures and retry outcomes.
•	Track payment events with provider IDs and idempotency keys.
•	Track entitlement denials and quota-exceeded events without logging sensitive payloads.
•	Track onboarding completion and abandonment.
•	Provide support/admin view of tenant subscription, effective features, usage, overrides, and event history.
19. Acceptance Criteria
17.	A visitor can view current public plans and select one; server validates plan availability.
18.	Trial signup provisions a complete tenant without manual developer intervention.
19.	Paid signup creates a tenant safely and unlocks paid entitlements only after verified payment.
20.	Developer Admin and public signup use the same provisioning service.
21.	Provisioning retries do not duplicate tenants or billing records.
22.	Tenant A cannot read, modify, export, download, or access Tenant B's data or files.
23.	Backend denies a feature when entitlement is absent, even if frontend route/UI is manipulated.
24.	Quota enforcement is concurrency-safe for relevant operations.
25.	RBAC denies actions a user is not authorized for even when plan includes the module.
26.	Google sign-in cannot link an existing account without adequate proof of ownership.
27.	Webhook signature validation and idempotency work; browser closure does not prevent payment reconciliation.
28.	Monthly/yearly billing dates are based on plan configuration.
29.	Expired tenants can reach safe renewal flow without accessing protected operations.
30.	Onboarding steps persist, resume, and accurately reflect completion/skip.
31.	Plan/feature/override changes are audited and cache invalidation is tested.
32.	Existing CRM modules and data pass regression tests after rollout.
20. Implementation Phases & Dependencies
Phase	Work	Exit gate
0 — Baseline & safety	Branch/schema audit, tenant isolation, route review, regression inventory	No unresolved critical isolation flaw; current behavior documented
1 — Catalog & plan model	Inventory modules, feature keys, plan matrix, quota definitions; schema migration plan	Product-approved catalog/matrix
2 — Provisioning	Shared provisioning service; transactional/idempotent flow; dev-admin/public reuse	Provisioning tests pass and rollback/retry safe
3 — Entitlements & limits	Central entitlement/usage services, backend enforcement, cache invalidation	Negative access and concurrency tests pass
4 — Self-service signup	Pricing page, registration, trial, workspace finder, safe auto-login	End-to-end signup works in staging
5 — Google identity	OAuth/OIDC, identity records, safe linking, sessions	Security tests and account-linking tests pass
6 — Billing reliability	Server orders, webhook, signature/idempotency, lifecycle, annual plans	Payment reconciliation and failure tests pass
7 — Admin management	Plan/feature/limit UI and tenant overrides	Admin changes safely update effective entitlements
8 — Onboarding	4-step wizard, invites, CSV/import/source connection	Progress persists and customers can complete setup
9 — Release hardening	Regression, isolation, load, backup/rollback, monitoring, gradual rollout	Production readiness checklist signed off

Recommended execution: phase-by-phase. Do not ask a coding agent to implement the entire PRD in one unreviewed pass.
21. Migration, Rollout & Rollback
•	Create a feature branch and backup current database/files before migrations.
•	Map existing plan/subscription/organization fields to the new model; avoid duplicate sources of truth.
•	Backfill feature catalog and plan mappings with a reviewed default matrix.
•	Run migrations on staging with representative tenants and production-like data.
•	Deploy backend enforcement before relying on frontend feature locks.
•	Roll out behind flags or tenant allowlists where feasible.
•	Monitor error rate, payment events, provisioning failures, and entitlement denials.
•	Prepare rollback for code and additive migrations; do not delete customer data as part of rollback.
22. Risks & Mitigations
Risk	Mitigation
Tenant data leakage	Tenant isolation audit, negative tests, trusted tenant context, scoped queries
Incomplete provisioning	Shared service, transaction boundaries, idempotency, provisioning-state tracking
Payment mismatch / duplicate unlock	Server verification, webhook signature, idempotent event processing
Plan rules scattered in code	Feature catalog and centralized entitlement service
Quota race conditions	Atomic quota reservation/increment and concurrency tests
Account linking takeover	Verified identity, provider subject, explicit safe linking
Expired customer lockout	Allow safe tenant resolution and owner renewal access
Breaking current CRM	Regression suite, phased deployment, backups, feature flags

23. Product Decisions Required
•	Final plan names, prices, monthly/yearly discounts, and tax display rules.
•	Trial duration and eligibility (one per organization/email/domain/device policy as decided).
•	Exact feature catalog based on the current modules and what is actually production-ready.
•	Limits: users, leads, properties/projects, storage, automation, imports, API rate limits.
•	Over-limit behavior: block, warn, soft grace, or upgrade; define per quota.
•	Downgrade behavior when current usage exceeds new limits (grandfather, read-only, block additions, or cleanup policy).
•	Proration and billing date rules for upgrades/downgrades.
•	Grace period and access policy for past_due/expired/cancelled subscriptions.
•	Data retention, deletion/export, and cancellation policy.
•	Google sign-in rollout and whether email verification is mandatory for all signup methods.
•	Welcome email/WhatsApp channels and messaging provider/consent rules.
24. Definition of Done
•	Code review completed and migrations verified.
•	Tenant isolation, authorization, entitlement, quota, provisioning, auth, and billing tests pass.
•	Existing modules pass regression tests.
•	Production configuration/secrets and webhook endpoints verified.
•	Logs/alerts and support/admin visibility are in place.
•	Customer-facing plan/pricing/upgrade messaging is approved.
•	Documentation and rollback instructions are available.
•	Release is staged and monitored; no critical security or data integrity issue remains.
25. Reference Architecture
Public Website → Plan Selection → Signup / Identity → Validation → Shared Provisioning → Tenant Workspace
Tenant Workspace → Subscription State → Entitlement Service → Usage Limit Service → RBAC → Module/API
Payment Provider → Verified Webhook → Subscription State Update → Entitlement Cache Invalidation → Customer Notification
Developer Admin → Plan Catalog / Tenant Overrides / Support Audit (privileged, audited)
Appendix A — Coding Agent Operating Rules
•	First inspect the repository, routes, schema, services, middleware, views, and tests. Do not assume the PRD describes the current code perfectly.
•	Produce an implementation plan and file impact list before editing.
•	Work phase-by-phase; stop at phase exit gate and report files changed, migrations, tests, risks, and remaining work.
•	Do not rewrite unrelated modules or refactor for style while implementing this scope.
•	Never weaken tenant isolation, auth, CSRF, or payment validation to make a flow work.
•	Do not hardcode plans/features/prices in frontend or controller logic.
•	Use existing conventions where sound; propose deviations with justification.
•	Add tests for success, failure, retry, unauthorized, cross-tenant, quota concurrency, and payment/webhook duplicate events.
•	Preserve data. Back up and make migrations reversible or safely forward-compatible.
•	Clearly mark any feature that is blocked by missing provider credentials, configuration, product decisions, or incomplete existing modules.
