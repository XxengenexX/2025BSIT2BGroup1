<!DOCTYPE html>

<html>

<head>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <title> Ewaste Express </title>

  <script src="homepage.js"></script>
  <link rel = "stylesheet" href = "assets/css/homepage.css"/>
</head>

<body>

<div class = "top_bar">
  <div class = "top_bar_logo">
    <img src = "images/logo.png">
  </div>
  <div class = "top_bar_links">
    <a href = "notification.html" class = "logo-button">
    <img src = "images/bell.png" alt = "Logo">
    </a>
    <a href = "help.html"> Home </a>
    <a href = "contact.html"> About Us </a>
    <a href = "login.html"> Login </a>
    <a href = " " class = "logo-button">
    <img src = "images/user.png" alt = "Logo">
    </a>
  </div>
</div>

<div class = "title ">
<header>
  <div class = "profile">
    <div class = "sep">
      <h2 class = "user"> Welcome, user! </h2>
        <div class ="sep2">
          <img src = "images/user.png" alt = "User Profile">
          <div class = "profile-info">
            <p> Last Name, First Name </p>
            <br>
            <p> Account Number: 2193183213 </p> <!-- Sample. Needs javascript or php -->
          </div>   
        </div>
    </div>
  </div>

  <div class = "pagetext">
    <h3> e-WASTE </h3>
    <h3> EXPRESS </h3>
    <p class = "waste"> WE FIND WASTE. </p>
  </div>

</header>
</div>

<div class = "main">
  <div class = "gallery-container">
      <a href = "trackshipments.php"> <div class = "gallery"> <img src = "images/track.png"> <div class = "text"> <p> Track </p> <p> Shipments </p> </div> </div> </a>
      <a href = "myshipments.php"> <div class = "gallery"> <img src = "images/myshipments.png"> <div class = "text"> <p> My </p> <p> Shipments </p> </div>  </div> </a>
      <a href = "schedule.php"> <div class = "gallery"> <img src = "images/schedule.png"> <div class = "text"> <p> Schedule</p> <p> Pickups </p> </div> </div> </a>
      <a href = "customercare.php"> <div class = "gallery"> <img src = "images/customer.png"> <div class = "text"> <p> Customer </p> <p> Care </p> </div> </div> </a>
      <a href = "find.php"> <div class = "gallery"> <img src = "images/findus.png"> <div class = "text"> <p> Find </p> <p> Us </p> </div> </div> </a>
      <a href = "rate.php"> <div class = "gallery"> <img src = "images/rate.png"> <div class = "text"> <p> Rate </p> <p> Calculator </p> </div></div> </a>
  </div>
</div>

  <br>
  <br>
  <br>
  <br>
  <br>
  <br>
  <br>

<div class = "aboutposition">
<fieldset class= "aboutus">
  <h2 class = "about"> About Us </h2>
  <p class = "about"> Lorem ipsum dolor sit amet consectetur adipisicing elit. Ipsa rem, hic ipsum fuga nobis itaque labore animi veritatis ratione enim natus a dicta voluptas doloremque fugit, voluptates aliquid inventore deserunt! </p>
</fieldset>

  <br>
  <br>
  <br>
  <br>

<fieldset class = "missvis">
  <h2 class = "about"> Mission and Vision </h2>
  <p class = "about"> Lorem, ipsum dolor sit amet consectetur adipisicing elit. Officiis eveniet accusantium nemo libero unde quos maiores? Fugit, mollitia animi accusamus necessitatibus quos, suscipit dolore soluta quibusdam eveniet blanditiis nostrum quisquam! </p>
</fieldset>

</div>

<div class = "workerimage">
  <div> <img src = "images/workerleft.png"> </div>
  <div> <img src = "images/workerright.png"> </div>
</div>


<?php require "views/footer.php"; ?>

</body>

</html>