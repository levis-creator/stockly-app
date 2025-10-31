# Stockly Mobile (Flutter)

Cross‑platform POS client for the Laravel backend.

## Run

- Flutter 3.24+, Dart 3
- From `frontend/`:

```bash
flutter pub get
flutter run -d chrome # or android/ios
```

### Tablet-first POS UI

- Navigate to POS tab. The layout mirrors a tablet POS:
  - Left: product grid with scan and quick-add actions
  - Right: `Current Order` sidebar with totals and `Continue`
- Payment flow (mocked):
  - Payment Methods → Cash/Card/Split
  - Card opens a dialog and uses a mocked processor
  - Split allows multiple parts and charges sequentially
  - A processing overlay is shown during split charges

## Structure

- `lib/app/` app shell, DI, router
- `lib/design_system/` tokens, theme
- `lib/features/` POS, Products, Inventory, Sales, Analytics, Settings
- `lib/common/payments/` mocked payment processor abstraction
- `lib/data/` local cache + sync stubs

## Key Flows (mocked where needed)
- POS: scan/add → cart with tiers/discounts → select payment (cash/card/split) → mocked charge → receipt
- Inventory: receive, adjust, transfer, stocktake (queued)
- Sales: list + detail, refund (role‑gated)
- Analytics: KPI tiles + trends chart

## Products Screen

- Paginated, searchable list with category chips (page size 12).
- Categories mirror POS: Cakes, Pastry, Ice Cream, Pancakes, Vegan, Drinks, Snacks, Breakfast, Lunch, Dinner.
- Add Product button opens a modal to create a product (Name, SKU, Price, Category).

## Offline & Sync
- Local DB and SyncManager are stubbed for now.
- Queued banner appears and a "Sync Now" action is available.

### Connectivity banner
- Requires `connectivity_plus` to display an always-visible offline banner above the bottom navigation (like YouTube).
- Add the dependency and fetch packages:

```bash
flutter pub add connectivity_plus
flutter pub get
```

The app will automatically show the banner whenever the device has no network connectivity.

## Backend connection (Auth)
- API base URL defaults to `http://localhost:8000`. You can override at build time:

```bash
flutter run --dart-define=API_BASE_URL=http://127.0.0.1:8000
```

### Dependencies
```bash
flutter pub add http shared_preferences flutter_dotenv
```

### Login flow
- Create env files in `frontend/` (example values):

```
.env.dev
API_BASE_URL=http://127.0.0.1:8000

.env.prod
API_BASE_URL=https://your-prod-domain.com
```

- Choose env at run time (defaults to `dev`):

```bash
flutter run --dart-define=ENV=dev  # uses .env.dev
flutter run --dart-define=ENV=prod # uses .env.prod
```

- Fallbacks: If no .env file is found, the app uses `--dart-define API_BASE_URL` or `http://localhost:8000`.
- POST `/api/v1/auth/login` with `{ email, password }` → saves `token`
- GET `/api/v1/auth/me` to load the user and set session
- POST `/api/v1/auth/logout` clears session

## Next
- Replace stubs with Drift DB + real SyncManager (push/pull)
- Hook to Laravel endpoints in `backend/` (`/api/v1/*`)
