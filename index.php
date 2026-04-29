<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <meta name="description" content="Infinity Sea Rentals offers jet ski and boat rentals with easy online booking, transparent pricing, and safety-first service." />
  <title>Infinity Sea Rentals | Jet Ski & Boat Rentals</title>
  <style>
    :root {
      --bg: #071a35;
      --panel: #0c2746;
      --accent: #d8b15b;
      --accent-dark: #ab8230;
      --text: #f4f7ff;
      --muted: #c8d5ee;
      --ok: #53db97;
      --card: #10345c;
      --royal: #1c3fa2;
    }

    * {
      box-sizing: border-box;
      margin: 0;
      padding: 0;
      font-family: Arial, sans-serif;
    }

    body {
      background: linear-gradient(180deg, #050f22 0%, #071a35 45%, #0e2e57 100%);
      color: var(--text);
      line-height: 1.5;
    }

    .container {
      width: min(1100px, 92%);
      margin: 0 auto;
    }

    header {
      position: sticky;
      top: 0;
      backdrop-filter: blur(7px);
      background: rgba(8, 31, 53, 0.88);
      border-bottom: 1px solid rgba(255, 255, 255, 0.08);
      z-index: 100;
    }

    .nav {
      display: flex;
      align-items: center;
      justify-content: space-between;
      padding: 14px 0;
    }

    .brand {
      font-size: 1.2rem;
      font-weight: bold;
      letter-spacing: 0.8px;
      color: #f7f2e8;
      text-transform: uppercase;
    }

    .brand span {
      color: var(--accent);
    }

    nav ul {
      list-style: none;
      display: flex;
      gap: 18px;
    }

    nav a {
      color: var(--muted);
      text-decoration: none;
      font-size: 0.95rem;
    }

    nav a:hover {
      color: var(--text);
    }

    .hero {
      padding: 84px 0 64px;
    }

    .hero-grid {
      display: grid;
      grid-template-columns: 1.2fr 1fr;
      gap: 30px;
      align-items: center;
    }

    h1 {
      font-size: clamp(2rem, 5vw, 3.3rem);
      line-height: 1.15;
      margin-bottom: 14px;
    }

    .lead {
      color: var(--muted);
      font-size: 1.07rem;
      margin-bottom: 26px;
      max-width: 52ch;
    }

    .btn-row {
      display: flex;
      gap: 12px;
      flex-wrap: wrap;
    }

    .btn {
      border: none;
      padding: 12px 18px;
      border-radius: 10px;
      font-weight: bold;
      cursor: pointer;
      text-decoration: none;
      display: inline-block;
    }

    .btn-primary {
      background: linear-gradient(135deg, #e5c880 0%, #c89a3e 100%);
      color: #1b2b4c;
    }

    .btn-primary:hover {
      background: linear-gradient(135deg, #f0d48f 0%, #ab8230 100%);
      color: #0f2341;
    }

    .btn-secondary {
      border: 1px solid rgba(255, 255, 255, 0.2);
      color: var(--text);
      background: transparent;
    }

    .hero-card {
      background: linear-gradient(170deg, rgba(15, 50, 96, 0.88), rgba(11, 31, 58, 0.96));
      border: 1px solid rgba(216, 177, 91, 0.45);
      border-radius: 16px;
      padding: 20px;
      box-shadow: 0 12px 30px rgba(0, 0, 0, 0.25);
    }

    .hero-card h3 {
      margin-bottom: 10px;
      color: var(--accent);
    }

    .brand-logo {
      width: 100%;
      max-width: 430px;
      border-radius: 12px;
      border: 1px solid rgba(216, 177, 91, 0.55);
      margin-bottom: 14px;
      background: white;
      padding: 6px;
    }

    section {
      padding: 48px 0;
    }

    .section-title {
      font-size: 1.75rem;
      margin-bottom: 18px;
    }

    .section-copy {
      color: var(--muted);
      max-width: 70ch;
      margin-bottom: 28px;
    }

    .fleet-grid,
    .pricing-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
      gap: 16px;
    }

    .card {
      background: var(--card);
      border: 1px solid rgba(216, 177, 91, 0.35);
      border-radius: 14px;
      padding: 16px;
    }

    .card h3 {
      margin-bottom: 10px;
      font-size: 1.1rem;
    }

    .muted {
      color: var(--muted);
      font-size: 0.95rem;
    }

    .price {
      font-size: 1.5rem;
      font-weight: bold;
      margin: 12px 0 8px;
      color: var(--accent);
    }

    .booking-wrapper {
      display: grid;
      grid-template-columns: 1.1fr 0.9fr;
      gap: 20px;
      align-items: start;
    }

    form {
      background: var(--panel);
      border-radius: 14px;
      border: 1px solid rgba(216, 177, 91, 0.3);
      padding: 18px;
    }

    .field {
      margin-bottom: 14px;
    }

    label {
      display: block;
      margin-bottom: 6px;
      font-size: 0.92rem;
      color: var(--muted);
    }

    input,
    select,
    textarea {
      width: 100%;
      padding: 11px 10px;
      border-radius: 10px;
      border: 1px solid rgba(255, 255, 255, 0.18);
      background: #0b243c;
      color: var(--text);
      outline: none;
    }

    input:focus,
    select:focus,
    textarea:focus {
      border-color: var(--accent);
      box-shadow: 0 0 0 3px rgba(216, 177, 91, 0.18);
    }

    .form-note {
      color: var(--muted);
      font-size: 0.85rem;
      margin-top: 8px;
    }

    .quote-box {
      background: var(--panel);
      border: 1px solid rgba(216, 177, 91, 0.3);
      border-radius: 14px;
      padding: 18px;
    }

    .quote-value {
      font-size: 2rem;
      font-weight: 700;
      color: var(--ok);
      margin: 8px 0 2px;
    }

    .faq details {
      background: rgba(255, 255, 255, 0.05);
      border-radius: 10px;
      border: 1px solid rgba(216, 177, 91, 0.24);
      padding: 12px 14px;
      margin-bottom: 10px;
    }

    .faq summary {
      cursor: pointer;
      font-weight: 600;
    }

    footer {
      padding: 30px 0;
      text-align: center;
      color: var(--muted);
      border-top: 1px solid rgba(255, 255, 255, 0.1);
      margin-top: 34px;
    }

    @media (max-width: 860px) {
      .hero-grid,
      .booking-wrapper {
        grid-template-columns: 1fr;
      }

      nav ul {
        display: none;
      }
    }
  </style>
</head>
<body>
  <header>
    <div class="container nav">
      <div class="brand">Infinity Sea <span>Rentals</span></div>
      <nav>
        <ul>
          <li><a href="#fleet">Fleet</a></li>
          <li><a href="#pricing">Pricing</a></li>
          <li><a href="#booking">Booking</a></li>
          <li><a href="#faq">FAQ</a></li>
        </ul>
      </nav>
    </div>
  </header>

  <main>
    <section class="hero">
      <div class="container hero-grid">
        <div>
          <h1>Jet Ski & Boat Rentals for Your Best Day on the Water</h1>
          <p class="lead">
            Fast online booking, safety-first equipment, and premium waterfront experiences.
            Choose a jet ski for speed or a boat for family cruising.
          </p>
          <div class="btn-row">
            <a class="btn btn-primary" href="#booking">Book Now</a>
            <a class="btn btn-secondary" href="#fleet">View Fleet</a>
          </div>
        </div>
        <div class="hero-card">
          <img class="brand-logo" src="./infinity-sea-logo.png" alt="Infinity Sea Rentals logo" />
          <h3>Why Rent with Infinity Sea?</h3>
          <p class="muted">Licensed guides, life jackets included, and easy check-in.</p>
          <ul style="margin-top: 12px; margin-left: 18px;">
            <li>Fuel included on all rentals</li>
            <li>Free safety orientation</li>
            <li>Online waivers and quick checkout</li>
          </ul>
        </div>
      </div>
    </section>

    <section id="fleet">
      <div class="container">
        <h2 class="section-title">Our Fleet</h2>
        <p class="section-copy">
          All vehicles are inspected daily and cleaned between rentals. Perfect for tourists, families, and adventure seekers.
        </p>
        <div class="fleet-grid">
          <article class="card">
            <h3>Yamaha VX Jet Ski</h3>
            <p class="muted">2 riders · 125 HP · beginner-friendly handling</p>
          </article>
          <article class="card">
            <h3>Sea-Doo GTI Jet Ski</h3>
            <p class="muted">3 riders · stable hull · great for couples</p>
          </article>
          <article class="card">
            <h3>20ft Bowrider Boat</h3>
            <p class="muted">8 passengers · shade canopy · Bluetooth audio</p>
          </article>
          <article class="card">
            <h3>24ft Pontoon Boat</h3>
            <p class="muted">10 passengers · lounge seats · family favorite</p>
          </article>
        </div>
      </div>
    </section>

    <section id="pricing">
      <div class="container">
        <h2 class="section-title">Transparent Pricing</h2>
        <div class="pricing-grid">
          <article class="card">
            <h3>Jet Ski - 1 Hour</h3>
            <p class="price">$120</p>
            <p class="muted">Includes fuel + safety gear</p>
          </article>
          <article class="card">
            <h3>Jet Ski - 2 Hours</h3>
            <p class="price">$220</p>
            <p class="muted">Best value for adventure rides</p>
          </article>
          <article class="card">
            <h3>Boat - Half Day</h3>
            <p class="price">$350</p>
            <p class="muted">4 hours with local route guidance</p>
          </article>
          <article class="card">
            <h3>Boat - Full Day</h3>
            <p class="price">$620</p>
            <p class="muted">8 hours for islands and beaches</p>
          </article>
        </div>
      </div>
    </section>

    <section id="booking">
      <div class="container">
        <h2 class="section-title">Reserve Your Rental</h2>
        <p class="section-copy">Submit your booking details and get an instant estimate.</p>

        <div class="booking-wrapper">
          <form id="bookingForm">
            <div class="field">
              <label for="fullName">Full Name</label>
              <input id="fullName" name="fullName" type="text" placeholder="Your name" required />
            </div>
            <div class="field">
              <label for="email">Email</label>
              <input id="email" name="email" type="email" placeholder="you@example.com" required />
            </div>
            <div class="field">
              <label for="rentalType">Rental Type</label>
              <select id="rentalType" name="rentalType" required>
                <option value="">Select one...</option>
                <option value="jet-1">Jet Ski - 1 Hour</option>
                <option value="jet-2">Jet Ski - 2 Hours</option>
                <option value="boat-half">Boat - Half Day</option>
                <option value="boat-full">Boat - Full Day</option>
              </select>
            </div>
            <div class="field">
              <label for="date">Rental Date</label>
              <input id="date" name="date" type="date" required />
            </div>
            <div class="field">
              <label for="notes">Notes</label>
              <textarea id="notes" name="notes" rows="4" placeholder="Group size, special requests, etc."></textarea>
            </div>
            <button class="btn btn-primary" type="submit">Submit Booking</button>
            <p class="form-note">Demo project: this form shows an estimate and stores no data on a server.</p>
          </form>

          <aside class="quote-box">
            <h3>Estimated Total</h3>
            <p class="quote-value" id="quoteValue">$0</p>
            <p class="muted" id="quoteDetails">Choose a rental type to calculate your estimate.</p>
            <hr style="margin: 14px 0; border-color: rgba(255,255,255,0.12);" />
            <h4>Included in Every Booking</h4>
            <ul style="margin-left: 18px; margin-top: 8px;">
              <li>Certified safety gear</li>
              <li>Orientation briefing</li>
              <li>Dock assistance</li>
            </ul>
          </aside>
        </div>
      </div>
    </section>

    <section id="faq" class="faq">
      <div class="container">
        <h2 class="section-title">Frequently Asked Questions</h2>
        <details>
          <summary>Do I need prior experience?</summary>
          <p class="muted">No. We provide an orientation and route recommendations for beginners.</p>
        </details>
        <details>
          <summary>What should I bring?</summary>
          <p class="muted">Bring ID, sunscreen, water, and a change of clothes for comfort.</p>
        </details>
        <details>
          <summary>Can I cancel my booking?</summary>
          <p class="muted">Yes. Free cancellation up to 24 hours before your rental time.</p>
        </details>
      </div>
    </section>
  </main>

  <footer>
    <div class="container">
      <p>Infinity Sea Rentals · 123 Marina Drive · (555) 012-7788 · info@infinitysea.com</p>
    </div>
  </footer>

  <script>
    const form = document.getElementById("bookingForm");
    const rentalType = document.getElementById("rentalType");
    const quoteValue = document.getElementById("quoteValue");
    const quoteDetails = document.getElementById("quoteDetails");

    const prices = {
      "jet-1": 120,
      "jet-2": 220,
      "boat-half": 350,
      "boat-full": 620
    };

    function updateEstimate() {
      const selected = rentalType.value;
      const amount = prices[selected] || 0;
      quoteValue.textContent = `$${amount}`;
      quoteDetails.textContent = amount
        ? "Final amount may vary by add-ons and local taxes."
        : "Choose a rental type to calculate your estimate.";
    }

    rentalType.addEventListener("change", updateEstimate);

    form.addEventListener("submit", (event) => {
      event.preventDefault();
      updateEstimate();

      const name = document.getElementById("fullName").value.trim();
      const chosenDate = document.getElementById("date").value;

      if (!rentalType.value) {
        alert("Please select a rental type.");
        return;
      }

      alert(`Thanks, ${name}! Your request for ${chosenDate} was received. We will email confirmation shortly.`);
      form.reset();
      updateEstimate();
    });
  </script>
</body>
<img src="./infinity-sea-logo.png" alt="Infinity Sea Rentals brand mark with stylized ocean wave and company name, suggesting calm coastal adventure" style="display:none;" />
</body>
</html>