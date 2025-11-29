<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>About Us - JourneyMate</title>
    <script src="https://cdn.tailwindcss.com"></script>
  </head>
  <body class="bg-gray-50 text-gray-900">
    <header class="bg-blue-700">
      <?php include 'nav.php'; ?>
    </header>

    <main class="max-w-5xl mx-auto p-8 bg-white shadow-lg rounded-lg mt-24">
      <h1 class="text-4xl font-bold mb-6 text-center text-blue-700">
        About Us
      </h1>
      <p class="text-lg text-gray-700 mb-6 text-center">
        JourneyMate is your trusted partner for seamless and hassle-free train
        bookings. Our platform offers a user-friendly interface, secure
        transactions, and a smooth booking experience.
      </p>

      <div class="grid md:grid-cols-3 gap-6 text-center">
        <div class="p-6 bg-blue-100 rounded-lg shadow-md">
          <h2 class="text-xl font-semibold text-blue-700">
            Fast & Easy Bookings
          </h2>
          <p class="text-gray-600 mt-2">
            Book your train tickets in just a few clicks.
          </p>
        </div>
        <div class="p-6 bg-blue-100 rounded-lg shadow-md">
          <h2 class="text-xl font-semibold text-blue-700">Secure Payments</h2>
          <p class="text-gray-600 mt-2">
            Your transactions are protected with top security.
          </p>
        </div>
        <div class="p-6 bg-blue-100 rounded-lg shadow-md">
          <h2 class="text-xl font-semibold text-blue-700">24/7 Support</h2>
          <p class="text-gray-600 mt-2">
            We are here to assist you anytime, anywhere.
          </p>
        </div>
      </div>
    </main>

    <footer class="bg-blue-700 text-white mt-12 p-8 text-center shadow-lg">
      <div class="container mx-auto">
        <p class="text-xl font-semibold">JourneyMate - Your Travel Companion</p>
        <p class="mt-2">
          &copy; <span id="year"></span> JourneyMate. All Rights Reserved.
        </p>
        <div class="flex justify-center space-x-6 mt-4">
          <a href="#" class="hover:underline text-lg">Privacy Policy</a>
          <a href="#" class="hover:underline text-lg">Terms of Service</a>
          <a href="#" class="hover:underline text-lg">Contact Us</a>
        </div>
      </div>
    </footer>

    <script>
      document.getElementById("year").textContent = new Date().getFullYear();
    </script>
  </body>
</html>
