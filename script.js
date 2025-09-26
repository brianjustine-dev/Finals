let bookedSlots = {};
const allTimeRanges = [
    "10:00 AM - 11:00 AM",
    "11:00 AM - 12:00 PM",
    "12:00 PM - 1:00 PM",
    "1:00 PM - 2:00 PM",
    "2:00 PM - 3:00 PM",
    "3:00 PM - 4:00 PM",
    "4:00 PM - 5:00 PM",
    "5:00 PM - 6:00 PM",
    "6:00 PM - 7:00 PM",
    "7:00 PM - 8:00 PM",
];

function showRoomInfo(roomName) {
    document.getElementById('roomModal').style.display = 'block';
    document.getElementById('modalRoomTitle').innerText = `${roomName} Booking`;
    document.getElementById('roomName').value = roomName;

    const bookingDate = document.getElementById('bookingDate').value;
    updateTimeSlots(roomName, bookingDate);

    const rateDetailsContainer = document.getElementById('rateDetails');
    rateDetailsContainer.innerHTML = `
        <h4>Rate Details:</h4>
        <p><strong>Movie Rate:</strong> ₱320 / 2 hours (Good for 2 pax)</p>
        <p><strong>Karaoke Rate:</strong> ₱280 / hour for 2 pax</p>
        <p><strong>Gaming Rate:</strong> ₱350 / hour for 2 pax</p>
        <p><strong>Additional Person:</strong> ₱90 each for all services</p>
        <p><strong>Succeeding Hour:</strong> ₱100 per hour for movie or gaming</p>
    `;
}

function updateTimeSlots(roomName, date) {
    const timeSelect = document.getElementById('bookingTime');
    timeSelect.innerHTML = "";  
    const booked = (bookedSlots[roomName] && bookedSlots[roomName][date]) || [];
    const availableSlots = allTimeRanges.filter(slot => !booked.includes(slot));

    availableSlots.forEach(slot => {
        const option = document.createElement("option");
        option.value = slot;
        option.textContent = slot;
        timeSelect.appendChild(option);
    });
}

function closeModal() {
    document.getElementById('roomModal').style.display = 'none';
}

function submitBooking() {
    const name      = document.getElementById('userName').value;
    const date      = document.getElementById('bookingDate').value;
    const timeRange = document.getElementById('bookingTime').value;
    const room      = document.getElementById('roomName').value;
    const service   = document.getElementById('serviceType').value;

    const bookingData = {
        name: name,
        booking_date: date,
        time_range: timeRange,
        room: room,
        service: service
    };
    fetch('save_booking.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify(bookingData)
    })
    .then(response => response.json())
    .then(data => {
        console.log(data);
        if (data.success) {
            alert('Booking successful!');
            closeModal();
            
            updateBookingSummary(bookingData);
        } else {
            alert('Error: ' + data.error);
        }
    })
    .catch(err => {
        console.error(err);
        alert('An error occurred while saving the booking.');
    });
}



document.addEventListener('DOMContentLoaded', function () {
    const bookingSummaryContainer = document.getElementById('bookingSummaryContainer');

    fetch('get_bookings.php')
        .then(response => response.json())
        .then(bookings => {
            if (bookings.length === 0) {
                bookingSummaryContainer.innerHTML = '<p>No bookings to display yet.</p>';
                return;
            }

            bookings.forEach((booking) => {
                if (!bookedSlots[booking.room]) {
                    bookedSlots[booking.room] = {};
                }
                if (!bookedSlots[booking.room][booking.booking_date]) {
                    bookedSlots[booking.room][booking.booking_date] = [];
                }
                bookedSlots[booking.room][booking.booking_date].push(booking.time_range);

                const bookingDetails = document.createElement('div');
                bookingDetails.classList.add('booking-details');

                bookingDetails.innerHTML = `
                    <h3>Booking:</h3>
                    <p><strong>Name:</strong> ${booking.name}</p>
                    <p><strong>Room:</strong> ${booking.room}</p>
                    <p><strong>Date:</strong> ${booking.booking_date}</p>
                    <p><strong>Time:</strong> ${booking.time_range}</p>
                    <p><strong>Service:</strong> ${booking.service}</p>
                `;

                bookingSummaryContainer.appendChild(bookingDetails);
            });
        })
        .catch(error => {
            console.error('Error loading bookings:', error);
        });
});

function updateBookingSummary(booking) {
    const bookingSummaryContainer = document.getElementById('bookingSummaryContainer');
    const bookingDetails = document.createElement('div');
    bookingDetails.classList.add('booking-details');

    bookingDetails.innerHTML = `
        <h3>Booking:</h3>
        <p><strong>Name:</strong> ${booking.name}</p>
        <p><strong>Room:</strong> ${booking.room}</p>
        <p><strong>Date:</strong> ${booking.booking_date}</p>
        <p><strong>Time:</strong> ${booking.time_range}</p>
        <p><strong>Service:</strong> ${booking.service}</p>
    `;

    bookingSummaryContainer.appendChild(bookingDetails);

    if (!bookedSlots[booking.room]) {
        bookedSlots[booking.room] = {};
    }
    if (!bookedSlots[booking.room][booking.booking_date]) {
        bookedSlots[booking.room][booking.booking_date] = [];
    }
    bookedSlots[booking.room][booking.booking_date].push(booking.time_range);

    const currentDate = document.getElementById('bookingDate').value;
    updateTimeSlots(booking.room, currentDate);
}

