<!DOCTYPE html>
<html>

<head>
  <title>Popup on Link Click</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      text-align: center;
      margin-top: 100px;
    }

    a {
      text-decoration: none;
      color: #007BFF;
      font-size: 18px;
    }

    a:hover {
      color: #0056b3;
    }

    /* Popup box style */
    #popupMessage {
      display: none;
      position: fixed;
      top: 30%;
      left: 50%;
      transform: translate(-50%, -50%);
      background-color: #fff;
      padding: 20px 30px;
      border-radius: 10px;
      box-shadow: 0 5px 15px rgba(0, 0, 0, 0.3);
      z-index: 9999;
    }

    #popupMessage button {
      margin-top: 15px;
      padding: 8px 16px;
      background-color: rgb(168, 170, 43);
      color: white;
      border: none;
      border-radius: 6px;
      cursor: pointer;
    }
  </style>
</head>

<body>
  <p>By clicking Submit, you agree to our</p>
  <a href="#" onclick="showPopup()">Terms and Condition, </a>
  <a href="#" onclick="showPopup1()">Privacy and Policy <i class="fa-solid fa-temperature-full"></i>
    <i class="fa-solid fa-temperature-full"></i>
  </a>


  <!-- Hidden popup message -->
  <div id="popupMessage">
    <p>This is a custom popup message!</p>
    <button onclick="closePopup()">Accept</button>
  </div>

  <script>
    function showPopup() {
      document.getElementById('popupMessage').style.display = 'block';
    }

    function closePopup() {
      document.getElementById('popupMessage').style.display = 'none';
    }
  </script>

</body>

</html>