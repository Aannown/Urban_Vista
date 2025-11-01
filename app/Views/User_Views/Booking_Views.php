<!-- Book Appointment Button -->
<button class="btn btn-outline-theme w-100" type="button" data-bs-toggle="collapse" data-bs-target="#appointmentSection">
  <h4>Book an Appointment</h4>
</button>

<!-- Appointment Booking Form Section -->
<div class="collapse mt-2" id="appointmentSection">
  <div class="appoint-box card-body">
    <!-- Form starts -->
    <form id="appointmentForm" action="<?= site_url('/Triovista/units/set/booking') ?>" method="post">
      
      <div class="mb-2">
        <label for="fullname" class="form-label">Full Name</label>
        <input type="text" class="form-control" id="fullname" name="client_name" required />
      </div>

      <div class="mb-2">
        <label for="contact" class="form-label">Contact Number</label>
        <input type="tel" class="form-control" id="contact" name="contact" required />
      </div>

      <div class="mb-2">
        <label for="email" class="form-label">Email Address</label>
        <input type="email" class="form-control" id="email" name="email" required />
      </div>

      <div class="mb-2">
  <label for="preferredDate" class="form-label">Preferred Date</label>
  <input type="date" class="form-control" id="preferredDate" name="preferred_date" required />
  <div class="form-text">Only weekdays and saturday between 3 and 15 days from today are allowed.</div>
</div>
      <div class="mt-4 mb-2">
        <label for="timeSlot" class="form-label">Preferred Time</label>
        <select class="form-control" id="timeSlot" name="preferred_time" required>
          <option selected disabled>Choose Timeslot</option>
          <option value="10AM-11AM">10:00 AM - 11:00 AM</option>
          <option value="3PM-4PM">03:00 PM - 04:00 PM</option>
        </select>
      </div>

  
      <!-- Hidden: verification code + building slug -->
      <input type="hidden" name="verification_code" id="verification_code" />
      <input type="hidden" name="building_name" value="<?= esc($unit['slug']) ?>" />

      <!-- Modal trigger -->
      <button type="button" class="btn btn-outline-theme mt-3" data-bs-toggle="modal" data-bs-target="#confirmModal">
        Submit
      </button>
    </form>
  </div>
</div>

<!-- Modal -->
 <div class="modal fade" id="confirmModal" tabindex="-1" aria-labelledby="confirmModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="confirmModalLabel">Confirm Appointment</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        Are you sure you want to book this appointment?  
        <br /><br />
        Your verification code: <strong id="displayCode" class="text-primary fs-5"></strong>
        <br /><br />
        Please remember this confirmation code for future reference. Our agent will contact you shortly to confirm the details of your appointment.
        <br /><br />
        <small class="text-muted">
          By confirming, you agree to our <a href="/Triovista/privacy-policy" target="_blank">Data Privacy Policy</a> and appointment agreement terms.
        </small>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
        <button type="button" class="btn btn-primary" id="confirmSubmit">Yes, Confirm</button>
      </div>
    </div>
  </div>
</div>

<!-- JS -->
<script>
  let verificationCode = '';

  document.getElementById('confirmModal').addEventListener('show.bs.modal', function () {
    // Generate 6-digit code
    verificationCode = Math.floor(100000 + Math.random() * 900000);
    document.getElementById('displayCode').textContent = verificationCode;
  });

  document.getElementById('confirmSubmit').addEventListener('click', function () {
    document.getElementById('verification_code').value = verificationCode;
    document.getElementById('appointmentForm').submit();
  });
</script>


<script>
  const preferredDateInput = document.getElementById('preferredDate');
  const today = new Date();

  // Calculate valid date range
  const minDate = new Date();
  minDate.setDate(today.getDate() + 3);
  const maxDate = new Date();
  maxDate.setDate(today.getDate() + 15);

  // Format date to YYYY-MM-DD
  const formatDate = (date) => {
    const y = date.getFullYear();
    const m = ('0' + (date.getMonth() + 1)).slice(-2);
    const d = ('0' + date.getDate()).slice(-2);
    return `${y}-${m}-${d}`;
  };

  preferredDateInput.min = formatDate(minDate);
  preferredDateInput.max = formatDate(maxDate);

  // Prevent selecting weekends
  preferredDateInput.addEventListener('change', function () {
    const selected = new Date(this.value);
    const day = selected.getDay(); // 0 = Sunday, 6 = Saturday
    if (day === 0) {
      alert('Sunday are not allowed. Please select a weekday or saturday.');
      this.value = ''; // Reset input
    }
  });
</script>
