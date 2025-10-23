<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Hotel Reservation Form</title>

  <!-- ✅ Add Inknut Antiqua Font -->
  <link href="https://fonts.googleapis.com/css2?family=Inknut+Antiqua:wght@400;600;700&display=swap" rel="stylesheet">

   <style>
    body {
      font-family: 'Segoe UI', sans-serif;
      background-color: #f9f9f9;
      padding: 2rem;
      color: #333;
    }

    h1, h2.title-font {
      font-family: 'Inknut Antiqua', serif;
      color: #004d40;
      text-align: center;
      margin: 0;
      line-height: 1.2;
    }

    /* ✅ Center the "Guest Information" & "Contact Information" headings */
    h2 {
      text-align: center;
      color: #004d40;
      margin-top: 2rem;
      margin-bottom: 1rem;
      font-family: 'Inknut Antiqua', serif;
    }

    /* ...rest of your styles remain unchanged... */


    .header-container {
      text-align: center;
      margin-bottom: 1.5rem;
    }

    .summary-box {
      max-width: 850px;
      margin: 2rem auto;
      display: flex;
      justify-content: space-between;
      align-items: center;
      background: linear-gradient(to bottom right, #f3f3f3, #e8e8e8);
      padding: 1.5rem 2rem;
      border-radius: 15px;
      box-shadow: 0 3px 10px rgba(0,0,0,0.1);
    }

    .summary-left {
      font-size: 1.2rem;
      font-weight: bold;
    }

    .summary-right {
      flex: 1;
      margin-left: 1.5rem;
      color: #333;
      font-weight: 500;
      line-height: 1.5;
    }

    form {
      max-width: 900px;
      margin: auto;
      background-color: #fff;
      padding: 2rem;
      border-radius: 10px;
      box-shadow: 0 0 10px rgba(0,0,0,0.1);
    }

    .form-group {
      margin-bottom: 1.5rem;
    }

    label {
      display: block;
      font-weight: bold;
      margin-bottom: 0.3rem;
    }

    input, select, textarea {
      width: 100%;
      padding: 0.5rem;
      border: 1px solid #ccc;
      border-radius: 5px;
    }

    .inline-group {
      display: flex;
      gap: 1rem;
      flex-wrap: wrap;
    }

    .inline-group .form-group {
      flex: 1;
      min-width: 180px;
    }

    .hidden {
      display: none;
    }

    .submit-btn {
      width: 100%;
      padding: 1rem;
      background-color: #00796b;
      color: white;
      border: none;
      border-radius: 5px;
      font-size: 1rem;
      cursor: pointer;
      margin-top: 2rem;
    }

    .submit-btn:hover {
      background-color: #004d40;
    }

    .note {
      font-size: 0.9rem;
      margin-top: 1rem;
      color: #555;
    }

    .payment-links a {
      display: inline-block;
      margin-right: 1rem;
      color: #00796b;
      text-decoration: underline;
      font-weight: bold;
    }

    .add-btn {
      margin: 1rem 0;
      padding: 0.5rem 1rem;
      background-color: #00796b;
      color: white;
      border: none;
      border-radius: 5px;
      font-size: 0.9rem;
      cursor: pointer;
    }

    .add-btn:hover {
      background-color: #004d40;
    }
  </style>
</head>
<body>

  <div style="text-align:center; margin-bottom:2rem;">
    <h1 class="title-font" style="margin-bottom:0.5rem;">Hotel Reservation</h1>
    <h2 class="title-font" style="color:#00796b; font-weight:normal; margin-top:0;">Di Mahanap</h2>
  </div>

  <!-- ✅ One single form -->
  <form id="reservationForm" action="reservation_process.php" method="post">

    <!-- SUMMARY -->
    <div class="summary-box">
      <div class="summary-left">Suite Room</div>
      <div class="summary-right">
        On April 23, 2025, you reserved a <strong>Suite Room – Executive Suite</strong> at 
        <strong>Resort Di Mahanap.</strong><br>
        Your booking has been received and is being processed.
      </div>
    </div>

    <!-- MAIN INFORMATION -->
    <div class="inline-group">
      <div class="form-group">
        <label for="full-name">Full Name:</label>
        <input type="text" id="full-name" name="full-name" required>
      </div>

      <div class="form-group">
        <label for="email">Email Address:</label>
        <input type="email" id="email" name="email" required>
      </div>

      <div class="form-group">
        <label for="phone">Phone Number:</label>
        <input type="tel" id="phone" name="phone" required>
      </div>

      <div class="form-group">
        <label for="address">Address:</label>
        <input type="text" id="address" name="address" required>
      </div>

      <div class="form-group">
        <label for="checkin">Date of Check-In:</label>
        <input type="date" id="checkin" name="checkin" required>
      </div>

      <div class="form-group">
        <label for="checkout">Date of Check-Out:</label>
        <input type="date" id="checkout" name="checkout" required>
      </div>
    </div>

    <!-- GUEST INFORMATION -->
<!-- GUEST INFORMATION -->
<h2>Guest Information</h2>

<div class="guest-controls">
  <button type="button" class="add-btn" onclick="addGuestRow()">➕ Add Guest</button>
</div>

<div id="guest-container">
  <div class="guest-row">
    <div class="inline-group">
      <div class="form-group">
        <label>Name of Included:</label>
        <input type="text" name="guest-name[]" required />
      </div>
      <div class="form-group">
        <label>Age:</label>
        <input type="number" name="guest-age[]" required />
      </div>
      <div class="form-group">
        <label>Date of Birth:</label>
        <input type="date" name="guest-dob[]" required />
      </div>
      <div class="form-group">
        <label>Relationship:</label>
        <input type="text" name="guest-relationship[]" required />
      </div>
    </div>
  </div>
</div>


    <!-- TRANSPORT -->
    <div class="form-group">
      <label for="transport">Transportation Needed?</label>
      <select id="transport" name="transport" onchange="toggleTransportFields()">
        <option value="No">No</option>
        <option value="Yes">Yes</option>
      </select>
    </div>

    <div class="inline-group hidden" id="transport-fields">
      <div class="form-group">
        <label for="pickup">Pick-up Location:</label>
        <input type="text" id="pickup" name="pickup" />
      </div>
      <div class="form-group">
        <label for="dropoff">Drop-off Location:</label>
        <input type="text" id="dropoff" name="dropoff" />
      </div>
    </div>

    <!-- BREAKFAST -->
    <div class="form-group">
      <label for="breakfast">Include Breakfast?</label>
      <select id="breakfast" name="breakfast" onchange="toggleMealRequest()">
        <option value="No">No</option>
        <option value="Yes">Yes</option>
      </select>
    </div>

    <div class="form-group hidden" id="meal-request">
      <label for="special-request">Special Meal Request / Allergies:</label>
      <textarea id="special-request" name="special-request" rows="3"></textarea>
    </div>

    <!-- PAYMENT -->
    <div class="form-group">
      <label>Payment Method:</label>
      <div class="payment-links">
        <a href="https://gcash.com/">GCash</a>
        <a href="https://www.maya.ph/">PayMaya</a>
        <a href="https://www.bpi.com.ph/">BPI</a>
        <a href="https://www.bdo.com.ph/personal/digital/bdo-online">BDO</a>
      </div>
      <p class="note">
        If GCash / PayMaya / Bank Transfer, please send your payment transaction or receipt to our email!
      </p>
    </div>

    <!-- CONTACT INFO -->
    <div class="form-group">
      <h2>Contact Information</h2>
      <p class="note">
        For more inquiries and concerns, you may send it to our Reservation Team at 
        <strong>reservation@gmail.com</strong><br />
        Attn: Ms. Paula Tayag (<strong>TayagPaula04@gmail.com</strong>)
      </p>
    </div>

<button type="submit" class="submit-btn">SUBMIT NOW</button>


  </form>

  <script>
    function toggleTransportFields() {
      const transport = document.getElementById('transport').value;
      const fields = document.getElementById('transport-fields');
      fields.classList.toggle('hidden', transport !== 'Yes');
    }

    function toggleMealRequest() {
      const breakfast = document.getElementById('breakfast').value;
      const request = document.getElementById('meal-request');
      request.classList.toggle('hidden', breakfast !== 'Yes');
    }

    function addGuestRow() {
      const container = document.getElementById('guest-container');
      const newRow = document.createElement('div');
      newRow.classList.add('guest-row');
      newRow.innerHTML = `
        <div class="inline-group">
          <div class="form-group">
            <label>Name of Included:</label>
            <input type="text" name="guest-name[]" required />
          </div>
          <div class="form-group">
            <label>Age:</label>
            <input type="number" name="guest-age[]" required />
          </div>
          <div class="form-group">
            <label>Date of Birth:</label>
            <input type="date" name="guest-dob[]" required />
          </div>
          <div class="form-group">
            <label>Relationship:</label>
            <input type="text" name="guest-relationship[]" required />
          </div>
        </div>
      `;
      container.appendChild(newRow);
    }
  </script>
</body>
</html>
