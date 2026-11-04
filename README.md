# Petra's Kitchen and Cafe

A responsive web application for Petra's Kitchen and Cafe located in Norzagaray, Bulacan, overlooking the Sierra Madre mountain range. Built with Laravel 12, Livewire 3, and Tailwind CSS v4.

## Features

- **Interactive Menu:** Browse curated Filipino home-style dishes, pastas, snacks, espresso, and specialty beverages with price breakdowns and dietary details.
- **Private Event Inquiries:** Real-time event booking and inquiry form with interactive theme previews (Sunset Deck, Rustic Garden, Candlelight Dining, Exclusive Buyout) and package rates.
- **Location & Travel Time Estimator:** Interactive Leaflet map with satellite imagery and live travel time calculations (Drive, Motorcycle, Transit, Walk) from San Jose Del Monte, Bulacan.
- **Responsive Design:** Optimized for mobile phones (iOS & Android) and desktop displays with tactile interaction states.

## Tech Stack

- **Backend:** Laravel 12 (PHP 8.3+)
- **Frontend Interactivity:** Livewire 3, Alpine.js
- **Styling:** Tailwind CSS v4
- **Maps:** Leaflet.js with OpenStreetMap and Esri Satellite imagery
- **Database:** SQLite / MySQL

## Getting Started

### Prerequisites

- PHP 8.2 or higher
- Composer
- Node.js & npm

### Installation

1. Clone the repository:
   ```bash
   git clone https://github.com/Kurtramos3030/petras-kitchen.git
   cd petras-kitchen
   ```

2. Install dependencies:
   ```bash
   composer install
   npm install
   ```

3. Set up environment:
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

4. Run database migrations:
   ```bash
   php artisan migrate
   ```

5. Build frontend assets:
   ```bash
   npm run build
   ```

6. Start local development server:
   ```bash
   php artisan serve
   ```
   Visit `http://127.0.0.1:8000` in your browser.

## License

Open-source project under the [MIT license](LICENSE).
