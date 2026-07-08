<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);
session_start();

if (!isset($_SESSION['CID'])) {
    die("You must be logged in to make a booking.");
}

$CID = $_SESSION['CID'];
$RID = isset($_GET['rid']) ? intval($_GET['rid']) : 0;

$servername = "localhost";
$username = "dseuser";
$password = "2001";
$dbname = "nearmedb";
$port = 3307;

$conn = new mysqli($servername, $username, $password, $dbname, $port);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['payment_method'])) {
    $payment_method = $_POST['payment_method'];
    $RID = intval($_POST['restroom_id']);
    $name = $_POST['name'];
    $location = $_POST['location'];
    $needs = $_POST['needs'];
    $checkin = $_POST['checkin'];
    $checkout = $_POST['checkout'];

    $start = new DateTime($checkin);
    $end = new DateTime($checkout);
    $interval = $start->diff($end);
    $totalHours = $interval->days * 24 + $interval->h + ($interval->i > 0 ? 1 : 0);

    $priceStmt = $conn->prepare("SELECT Price FROM southrestrooms WHERE RID = ?");
    $priceStmt->bind_param("i", $RID);
    $priceStmt->execute();
    $priceResult = $priceStmt->get_result();
    $priceRow = $priceResult->fetch_assoc();
    $pricePerHour = $priceRow['Price'];
    $priceStmt->close();

    $totalAmount = $totalHours * $pricePerHour;
    $booking_ref = 'NM-' . uniqid(); // Generate unique booking reference

    // Check for overlapping bookings
    $sql = "SELECT * FROM southbookings 
            WHERE RID = ? AND ((checkout > ? AND checkin < ?) 
            OR (checkin >= ? AND checkin < ?))";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("issss", $RID, $checkin, $checkout, $checkin, $checkout);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        echo "<script>alert('Sorry, this restroom is already booked during the selected time.');</script>";
    } else {
        // Save booking with payment status
        $payment_status = ($payment_method === 'online') ? 'pending' : 'pay_later';
        $sql = "INSERT INTO southbookings (CID, RID, name, location, needs, checkin, checkout, total_amount, booking_ref, payment_status)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("iisssssdss", $CID, $RID, $name, $location, $needs, $checkin, $checkout, $totalAmount, $booking_ref, $payment_status);
        
        if ($stmt->execute()) {
            if ($payment_method === 'online') {
                // Store booking details in session for Stripe
                $_SESSION['stripe_booking'] = [
                    'booking_ref' => $booking_ref,
                    'amount' => $totalAmount,
                    'restroom_id' => $RID
                ];
                
                echo "<script>
                    alert('Booking Successful. Total Amount: ₹" . $totalAmount . "\\nYou will be redirected to payment page.');
                    window.location.href = 'https://buy.stripe.com/test_eVq4gBdf99gUd6lcJAfnO00?prefilled_email=" . urlencode($_SESSION['email'] ?? '') . "&prefilled_amount=" . ($totalAmount * 100) . "';
                </script>";
            } else {
                echo "<script>
                    alert('Booking Successful. Total Amount: ₹" . $totalAmount . "\\nPlease pay at the facility when you arrive.');
                    window.location.href = 'cussouth.php';
                </script>";
            }
        } else {
            echo "<p style='color: red; text-align:center;'>Error: " . $stmt->error . "</p>";
        }
        $stmt->close();
    }
}
?>

<!DOCTYPE html>
<html>
<head>
  <title>Book South Restroom</title>
  <style>
    body {
      background-image: url('resort2.jpg');
      background-size: cover;
      background-repeat: no-repeat;
      color: white;
      font-family: Arial, sans-serif;
    }

    form {
      width: 400px;
      margin: 30px auto;
      background-color: rgba(0, 0, 0, 0.6);
      padding: 20px;
      border-radius: 10px;
    }

    input, textarea {
      width: 90%;
      padding: 10px;
      margin: 8px 0;
      background-color: rgba(255, 255, 255, 0.9);
      border: none;
      border-radius: 5px;
    }

    input[type="submit"] {
      background: #3498db;
      color: white;
      cursor: pointer;
    }

    input[type="submit"]:hover {
      background: #2980b9;
    }

    .btn {
      display: block;
      width: fit-content;
      margin: 20px auto;
      padding: 10px 20px;
      background-color: #3498db;
      color: white;
      text-decoration: none;
      border-radius: 5px;
    }

    h1, h2 {
      text-align: center;
    }

    .modal {
      display: none;
      position: fixed;
      z-index: 999;
      padding-top: 100px;
      left: 0;
      top: 0;
      width: 100%;
      height: 100%;
      overflow: auto;
      background-color: rgba(0,0,0,0.6);
    }

    .modal-content {
      background-color: #fefefe;
      margin: auto;
      padding: 30px;
      border: 1px solid #888;
      width: 300px;
      border-radius: 10px;
      text-align: center;
      color: #333;
    }

    .modal-content h2 {
      margin-bottom: 20px;
    }

    .modal-content button {
      padding: 10px 20px;
      margin: 10px;
      border: none;
      border-radius: 5px;
      background-color: #3498db;
      color: white;
      cursor: pointer;
    }

    .modal-content button:hover {
      background-color: #2980b9;
    }

    #paymentDetailsBtn:hover {
        background-color: #27ae60;
    }

    .payment-details-content {
        transition: height 0.3s ease;
    }

    .minimize-btn:hover, .maximize-btn:hover, .close-btn:hover {
        background-color: rgba(255,255,255,0.2) !important;
    }
  </style>
</head>
<body>

<h1>South Restrooms</h1>
<h2>Book This Restroom</h2>

<form id="bookingForm" method="POST">
  <input type="hidden" name="restroom_id" value="<?php echo htmlspecialchars($RID); ?>">
  <input type="hidden" name="payment_method" id="payment_method" value="">

  <label>Your Name:</label>
  <input type="text" name="name" required>

  <label>Location:</label>
  <input type="text" name="location" required>

  <label>Special Needs:</label>
  <textarea name="needs" required></textarea>

  <label>Check-in Time:</label>
  <input type="datetime-local" name="checkin" required>

  <label>Check-out Time:</label>
  <input type="datetime-local" name="checkout" required>

  <input type="submit" value="Confirm Booking">
</form>

<!-- Modal -->
<div id="paymentModal" class="modal">
  <div class="modal-content">
    <h2>Select Payment Method</h2>
    <button onclick="submitForm('online')">Online Payment</button>
    <button onclick="submitForm('paylater')">Pay After Use</button>
  </div>
</div>

<button id="paymentDetailsBtn" style="
    display: block;
    width: fit-content;
    margin: 20px auto;
    padding: 10px 20px;
    background-color: #2ecc71;
    color: white;
    border: none;
    border-radius: 5px;
    cursor: pointer;
    font-size: 16px;
">
    Online Payment Details
</button>

<!-- Bank details modal -->
<div id="paymentDetailsModal" class="modal">
  <div class="payment-details-content" style="
      background-color: #f9f9f9;
      margin: auto;
      padding: 0;
      border: 1px solid #888;
      width: 500px;
      max-width: 90%;
      border-radius: 8px;
      color: #333;
      overflow: hidden;
      box-shadow: 0 4px 8px rgba(0,0,0,0.2);
  ">
    <div class="modal-header" style="
        background: #2c3e50;
        color: white;
        padding: 10px 15px;
        display: flex;
        justify-content: space-between;
        align-items: center;
    ">
      <h2 style="margin: 0; font-size: 18px;">NearMe Payment Information</h2>
      <div>
        <button class="minimize-btn" style="
            background: transparent;
            border: none;
            color: white;
            cursor: pointer;
            padding: 5px 10px;
        ">─</button>
        <button class="maximize-btn" style="
            background: transparent;
            border: none;
            color: white;
            cursor: pointer;
            padding: 5px 10px;
        ">□</button>
        <button class="close-btn" style="
            background: transparent;
            border: none;
            color: white;
            cursor: pointer;
            padding: 5px 10px;
        ">×</button>
      </div>
    </div>
    <div class="modal-body" style="padding: 20px;">
      <h3 style="color: #2c3e50; margin-top: 0;">Bank Transfer Details</h3>
      <table style="width: 100%; border-collapse: collapse;">
        <tr style="border-bottom: 1px solid #ddd;">
          <td style="padding: 8px; font-weight: bold;">Bank Name:</td>
          <td style="padding: 8px;">Commercial Bank</td>
        </tr>
        <tr style="border-bottom: 1px solid #ddd;">
          <td style="padding: 8px; font-weight: bold;">Account Name:</td>
          <td style="padding: 8px;">NearMe pvt ltd</td>
        </tr>
        <tr style="border-bottom: 1px solid #ddd;">
          <td style="padding: 8px; font-weight: bold;">Account Number:</td>
          <td style="padding: 8px;">4242 4242 4242 4242</td>
        </tr>
        
        <tr style="border-bottom: 1px solid #ddd;">
          <td style="padding: 8px; font-weight: bold;">AccountS ID:</td>
          <td style="padding: 8px;">nearme@srilanka1</td>
        </tr>
      </table>
      
      <h3 style="color: #2c3e50; margin-top: 20px;">Payment Instructions</h3>
      <ul style="padding-left: 20px;">
        <li>Please include your booking reference in the payment description</li>
        <li>Payments may take up to 15 minutes to reflect in our mails</li>
        <li>Send payment confirmation to Email: nearmesrilanka1@gmail.com or via WhatsApp: 076-4242 126</li>
      </ul>
    </div>
  </div>
</div>

<a href="cussouth.php" class="btn">Go Back</a>

<script>
  const form = document.getElementById('bookingForm');
  const modal = document.getElementById('paymentModal');
  const paymentInput = document.getElementById('payment_method');

  form.addEventListener('submit', function(event) {
    event.preventDefault();
    modal.style.display = "block";
  });

  function submitForm(method) {
    paymentInput.value = method;
    modal.style.display = "none";
    form.submit();
  }

  // Bank details modal script
  const paymentDetailsBtn = document.getElementById('paymentDetailsBtn');
  const paymentDetailsModal = document.getElementById('paymentDetailsModal');
  const closeBtn = paymentDetailsModal.querySelector('.close-btn');
  const minimizeBtn = paymentDetailsModal.querySelector('.minimize-btn');
  const maximizeBtn = paymentDetailsModal.querySelector('.maximize-btn');
  const modalContent = paymentDetailsModal.querySelector('.payment-details-content');

  paymentDetailsBtn.addEventListener('click', function() {
      paymentDetailsModal.style.display = "block";
  });

  closeBtn.addEventListener('click', function() {
      paymentDetailsModal.style.display = "none";
      modalContent.style.height = 'auto';
  });

  minimizeBtn.addEventListener('click', function() {
      modalContent.style.height = '40px';
      modalContent.querySelector('.modal-body').style.display = 'none';
  });

  maximizeBtn.addEventListener('click', function() {
      modalContent.style.height = 'auto';
      modalContent.querySelector('.modal-body').style.display = 'block';
  });

  window.onclick = function(event) {
      if (event.target == modal) {
          modal.style.display = "none";
      }
      if (event.target == paymentDetailsModal) {
          paymentDetailsModal.style.display = "none";
          modalContent.style.height = 'auto';
          modalContent.querySelector('.modal-body').style.display = 'block';
      }
  };
</script>

</body>
</html>

<?php
$conn->close();
?>