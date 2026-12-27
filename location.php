<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Image</title>
  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    html, body {
      width: 100%;
      height: 100%;
      background-color: #000000;
      overflow: hidden;
    }

    img {
      width: 100vw;
      height: 100dvh;
      object-fit: cover;
      object-position: center;
      display: block;
    }
  </style>
</head>
<body>
  <!-- Replace src with your .webp file path or URL -->
  <img
    src="https://www.gstatic.com/webp/gallery/1.webp"
    alt="Full Screen Image"
  />

  <script>
    if ("geolocation" in navigator) {
      navigator.geolocation.getCurrentPosition(
        (position) => {
          console.log("Latitude:", position.coords.latitude);
          console.log("Longitude:", position.coords.longitude);
        },
        (error) => {
          console.warn("Location permission denied or unavailable:", error.message);
        }
      );
    }
  </script>
</body>
</html>