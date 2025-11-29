document.addEventListener("DOMContentLoaded", () => {
  let availabletrains = document.querySelector(".availabletrains");
  if (!availabletrains.hasChildNodes()) {
    alert("No Trains Available");
    window.location.href = "index.php";
  }

  let seats = document.querySelectorAll(".seat.available");
  let coach = document.querySelector(".coach").textContent.trim();
  let displaybookbtn = document.querySelector(".displaybookbtn");
  let displayclickseat = document.querySelector(".displayclickseat");
  let availableCoaches = document.querySelectorAll(".availablecoach");
  let bookticket = document.querySelector(".bookticket");
  let passengerDetails = document.querySelectorAll(".passengerdetails");
  let closeBtn = document.querySelector("#closeBtn");
  let totalprice;
  let oneseatpriceElement = document.querySelector(".oneseatprice");
  let seatPrice = parseFloat(oneseatpriceElement.innerHTML) || 0;
  let passengerFormContainer = document.querySelector(
    "#passengerFormContainer"
  );

  let storedSeats = JSON.parse(localStorage.getItem("selectedSeats")) || [];

  availableCoaches.forEach((coachElement) => {
    coachElement.addEventListener("click", () => {
      localStorage.removeItem("selectedSeats");
      storedSeats = [];
      updateUI();
    });
  });

  storedSeats.forEach((storedSeat) => {
    if (storedSeat.coach === coach) {
      let seatNo = storedSeat.seatNo;
      let seat = document.getElementById("seat_" + seatNo);
      if (seat) {
        seat.classList.add("selected");
      }
    }
  });

  function updateUI() {
    let updatedSeats = JSON.parse(localStorage.getItem("selectedSeats")) || [];
    let noofseats = updatedSeats.length;
    let totalpriceElement = document.querySelector(".totalprice");

    if (updatedSeats.length > 0) {
      displaybookbtn.classList.remove("hidden");
    } else {
      displaybookbtn.classList.add("hidden");
    }

    let selectedSeatsHTML = updatedSeats
      .map(
        (seat) =>
          `<div class='bg-green-600 text-white px-1 py-1 rounded'>${seat.coach}/${seat.seatNo}</div>`
      )
      .join("");

    if (totalpriceElement && oneseatpriceElement) {
      let seatPrice = parseFloat(oneseatpriceElement.innerHTML) || 0;
      totalprice = (noofseats * seatPrice).toFixed(2);
      totalpriceElement.innerHTML = `₹${totalprice}`;
    } else {
      totalpriceElement.innerHTML = "₹0.00";
    }

    displayclickseat.innerHTML =
      selectedSeatsHTML ||
      "<span class='text-gray-500'>No seat selected</span>";
  }

  updateUI();

  seats.forEach((seat) => {
    seat.addEventListener("click", () => {
      let seatNo =
        seat.querySelector(".seatno")?.textContent.trim() || "Unknown";
      let seatType =
        seat.querySelector(".seat_type")?.textContent.trim() || "Unknown";
      let seatData = { coach, seatNo, seatType };

      if (seat.classList.contains("selected")) {
        seat.classList.remove("selected");
        storedSeats = storedSeats.filter(
          (s) => !(s.seatNo === seatNo && s.coach === coach)
        );
      } else {
        if (storedSeats.length < 6) {
          seat.classList.add("selected");
          storedSeats.push(seatData);
        } else {
          alert("You can select up to 6 seats only.");
          return;
        }
      }

      localStorage.setItem("selectedSeats", JSON.stringify(storedSeats));
      updateUI();
      console.log("Updated Selected Seats:", storedSeats);
    });
  });

  bookticket.addEventListener("click", () => {
    if (storedSeats.length > 0) {
      passengerDetails.forEach((e) => e.classList.remove("hidden"));
      generatePassengerForm(storedSeats);
    }
  });

  closeBtn?.addEventListener("click", () => {
    passengerDetails.forEach((e) => e.classList.add("hidden"));
  });

  function generatePassengerForm(seats) {
    passengerFormContainer.innerHTML = "";

    let formHTML = `
    <form action="insert_passenger.php" method="POST">
      <div class="mb-2 text-lg font-semibold">Total Price: ₹${totalprice}</div>
      <input type="hidden" name="price" value="${seatPrice}">
      <table class="w-full border-collapse border border-gray-300">
        <thead>
          <tr class="bg-gray-200">
            <th class="border border-gray-300 px-2 py-1">Coach</th>
            <th class="border border-gray-300 px-2 py-1">Seat No</th>
            <th class="border border-gray-300 px-2 py-1">Seat Type</th>
            <th class="border border-gray-300 px-2 py-1">Passenger Name</th>
          </tr>
        </thead>
        <tbody>
    `;

    seats.forEach((seat, index) => {
      formHTML += `
        <tr>
          <td class="border border-gray-300 px-2 py-1">
            <input type="hidden" name="coach[]" value="${seat.coach}"> ${seat.coach}
          </td>
          <td class="border border-gray-300 px-2 py-1">
            <input type="hidden" name="seatNo[]" value="${seat.seatNo}"> ${seat.seatNo}
          </td>
          <td class="border border-gray-300 px-2 py-1">
            <input type="hidden" name="seattype[]" value="${seat.seatType}"> ${seat.seatType}
          </td>
          <td class="border border-gray-300 px-2 py-1">
            <input type="text" id="passenger_${index}" name="passengerName[]" class="border p-1 rounded w-full" placeholder="Enter Name">
          </td>
        </tr>
      `;
    });

    formHTML += `
        </tbody>
      </table>
      <div class="mt-2">
        <input type="text" id="mobileNumber" class="border p-1 rounded w-full" name="mobile" placeholder="Enter Mobile Number">
      </div>
      <div class="mt-2">
        <input type="email" id="emailAddress" class="border p-1 rounded w-full" name="email" placeholder="Enter Email Address">
      </div>
      <button type="submit" id="savePassengers" name="savePassengers" class="confirmbook bg-blue-500 text-white px-3 py-2 rounded mt-3 w-full">Save & Confirm</button>
    </form>
    `;

    passengerFormContainer.innerHTML = formHTML;
  }
});
