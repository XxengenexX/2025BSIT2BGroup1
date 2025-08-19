<!DOCTYPE html>

<html>

<head>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <title> My Shipments </title>

  <script src="schedule.js"></script>
  <link rel = "stylesheet" href = "assets/css/schedule.css"/>
</head>

<body>

<div class = "top_bar2">
    <div class = "top_bar_logo2">
        <a href = "index.php"> <img src = "images/logo.png"> </a>
    </div>
  <div class = "myShipment">
    <h1> Schedule </h1>
    <h1> Pickup </h1>
  </div>
</div>

<br>

<div class = "track">

    <div class ="shipmentDetails">
      <div class = "sched">
        <div>
        <h1> SCHEDULE PICKUP </h1>
        </div>
        <div class ="map">
            <div>
              <h5> History: </h5>
            </div>
            <div class = info2>
              <h5> Details: </h5>
              <h5> Date: </h5>
              <h5> Time: </h5>
              <h5> Date Scheduled: </h5>
            </div>
        </div>
      </div>

      <div class = "status">
        <div class = "info">
        <h5>         </h5>
        <h5>         </h5>
        </div>
      </div>

       <div class = "status">
        <div class = "info">
        <h5>         </h5>
        <h5>         </h5>
        </div>
      </div>

       <div class = "status">
        <div class = "info">
        <h5>         </h5>
        <h5>         </h5>
        </div>
      </div>

       <div class = "status">
        <div class = "info">
        <h5>         </h5>
        <h5>         </h5>
        </div>
      </div>

    </div>

</div>

<?php require "views/footer.php"; ?>

</body>

</html>