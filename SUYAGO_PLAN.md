# SuyaGo - Architectural & Development Plan

## 1. Executive Summary
SuyaGo is a multi-vendor logistics and e-commerce platform encompassing 5 distinct user roles (Customer, Vendor, Rider, Admin, Super Admin). Because it handles real-time logistics and financial transactions, the architecture prioritizes **ACID compliance**, **real-time state synchronization**, and **security**.

## 2. Technology Stack
*   **Core:** Laravel 10 (PHP 8.1+)
*   **Frontend:** Livewire 3, Alpine.js, Tailwind CSS (TALL Stack)
*   **Database:** MySQL 8.0+ (InnoDB strict mode)
*   **Caching & Queues:** Redis
*   **Background Jobs:** Laravel Horizon
*   **Monitoring/Debugging:** Laravel Telescope
*   **API/Mobile Layer:** Laravel Sanctum (for PWA/Mobile API)
*   **Integrations:** Paystack (Payments/Transfers), Cloudinary (CDN/Media), Google Maps API (Routing/Distance), Mailtrap (Dev Emails)

## 3. Architectural Principles
As a standard for this project, all developers must adhere to the following principles:

1.  **Fat Models, Skinny Controllers:** Utilize FormRequests for validation. Keep controllers strictly for request routing and response returning.
2.  **Service Layer Pattern:** Complex business logic (especially around Orders, Wallets, and Commissions) must be abstracted into dedicated Service classes (e.g., `WalletService`, `OrderService`, `CommissionEngine`).
3.  **ACID Transactions:** Any operation touching the wallets, payments, or order state changes MUST be wrapped in `DB::transaction()`.
4.  **Strict Typing:** Enforce PHP 8.1 strict typing (`declare(strict_types=1);`). Use typed properties, return types, and readonly classes where applicable.
5.  **Idempotency:** Webhook handlers (e.g., Paystack) must be idempotent. Always check if a transaction/webhook has already been processed before mutating state.
6.  **Event-Driven Architecture:** Use Laravel Events and Listeners for decoupled side-actions (e.g., sending emails after an order is placed, logging activities).

## 4. Git & Branching Strategy
*   `main`: Production-ready code only. Deploys to Hetzner.
*   `develop`: Integration branch. Deploys to Railway (staging).
*   `feature/*`: New features (e.g., `feature/vendor-onboarding`).
*   `bugfix/*`: Non-critical bug fixes.
*   `hotfix/*`: Production critical fixes (branches off `main`, merges into `main` and `develop`).

## 5. Security Posture
*   **Webhooks:** Validate Paystack signatures (`x-paystack-signature`) via middleware before processing.
*   **Rate Limiting:** Implement strict rate limiting on all auth routes, payment endpoints, and order creation.
*   **Data Masking:** Never log passwords or full bank account numbers. Use Telescope's data pruning and hiding features to mask sensitive keys.

## 6. Testing Strategy
*   **Pest PHP:** Used for all Unit and Feature tests.
*   **Coverage:** 100% test coverage strictly required for `WalletService`, `CommissionEngine`, and `OrderService`.
*   **CI Validation:** GitHub actions will enforce PHPStan (Level 5+) and Pest tests passing before any merge to `develop` or `main`.
