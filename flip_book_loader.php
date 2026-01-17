<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Flip Book Loader</title>
  <style>
    body {
  background: #f0f0f0;
  display: flex;
  height: 100vh;
  justify-content: center;
  align-items: center;
  font-family: sans-serif;
}

.book-loader {
  text-align: center;
}

.book {
  position: relative;
  width: 60px;
  height: 80px;
  perspective: 600px;
  margin: 0 auto;
}

.page {
  position: absolute;
  width: 100%;
  height: 100%;
  background: #ffffff;
  border: 2px solid #ccc;
  box-shadow: 0 2px 5px rgba(0,0,0,0.1);
  transform-origin: left;
  animation: flip 1.5s infinite;
}

.page:nth-child(2) {
  animation-delay: 0.3s;
}

.page:nth-child(3) {
  animation-delay: 0.6s;
}

@keyframes flip {
  0% {
    transform: rotateY(0deg);
    z-index: 3;
  }
  50% {
    transform: rotateY(-180deg);
    z-index: 1;
  }
  100% {
    transform: rotateY(-180deg);
    z-index: 1;
  }
}

p {
  margin-top: 20px;
  color: #555;
  font-size: 16px;
}

  </style>
</head>
<body>

<div class="book-loader">
  <div class="book">
    <div class="page"></div>
    <div class="page"></div>
    <div class="page"></div>
  </div>
  <p>Loading...</p>
  <div id="main-content" style="display: none;">
  <h1>Welcome to the Main Content!</h1>
</div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
 $(document).ready(function() {
  setTimeout(function() {
    $(".book-loader").fadeOut(function() {
      $(".main-content").fadeIn();
    });
  }, 10000);
});
  
</script>
</body>
</html>
