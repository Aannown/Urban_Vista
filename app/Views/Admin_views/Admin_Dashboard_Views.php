<?php helper('url'); ?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Triovista Dashboard | <?= esc(session('user_role')) ?></title>

 <!-- Bootstrap & Icons -->
<link href="<?= base_url('assets/bootstrap/dist/css/bootstrap.min.css') ?>" rel="stylesheet" />
<link href="<?= base_url('assets/bootstrap-icons/font/bootstrap-icons.css') ?>" rel="stylesheet" />

<!-- Google Fonts (external, no need to convert) -->
<link href="https://fonts.googleapis.com/css2?family=Cormorant+SC&family=Figtree&display=swap" rel="stylesheet">

<!-- Custom CSS -->
<link rel="stylesheet" href="<?= base_url('assets/css/user_css/style.css') ?>">
<link rel="stylesheet" href="<?= base_url('assets/css/admin_css/admindashboard.css') ?>">

<!-- Bootstrap Bundle JS -->
<script src="<?= base_url('assets/bootstrap/dist/js/bootstrap.bundle.min.js') ?>"></script>

  <style>
    .admin-sidebar {
      width: 200px;
      top: 0;
      left: 0;
      z-index: 1;
    }

   .main-content {
  margin-left: 200px;
  padding-top: 10px; /* or less */
}

    .content-section {
      display: none;
      
    }

    .content-section.active {
      display: block;
    }
   /* * {
  outline: 1px dashed red;
}*/
#manage_users {
  border: 2px dashed red;
  min-height: 200px;
}
  </style>
</head>

<body>
  <!-- Top Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark fixed-top shadow">
  <div class="container-fluid">
    <a class="navbar-brand" href="#"><img src="<?= base_url('assets/images/NAVLOGO.png') ?>" alt="Logo" style="height: 30px;" /></a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>

    <!-- Right-side logout -->
    <div class="d-flex ms-auto align-items-center">
      <span class="text-white me-3">
         Hi, <?= esc(session('user_name')) ?> | <?= esc(session('user_role')) ?>
         </span>
      <button class="btn btn-outline-light btn-sm" onclick="confirmLogout()">Logout</button>
    </div>
  </div>
</nav>
<!-- Flash Toast Notifications -->
  <?php if(session()->getFlashdata('error')): ?>
    <div class="toast-container position-fixed top-0 end-0 p-3" style="z-index: 1055;">
      <div class="toast text-bg-danger show" role="alert" aria-live="assertive" aria-atomic="true">
        <div class="d-flex">
          <div class="toast-body">
            <?= session()->getFlashdata('error') ?>
          </div>
          <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
        </div>
      </div>
    </div>
  <?php endif; ?>

  <?php if(session()->getFlashdata('success')): ?>
    <div class="toast-container position-fixed top-0 end-0 p-3" style="z-index: 1055;">
      <div class="toast text-bg-success show" role="alert" aria-live="assertive" aria-atomic="true">
        <div class="d-flex">
          <div class="toast-body">
            <?= session()->getFlashdata('success') ?>
          </div>
          <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
        </div>
      </div>
    </div>
  <?php endif; ?>


  <!-- Admin Sidebar -->
  <nav class="admin-sidebar bg-dark text-white position-fixed vh-100 p-3">
    <h5 class="text-white mt-5"><?= esc(session('user_role')) ?> Panel</h5>
    <ul class="nav flex-column mt-3">
      <li class="nav-item">
        <a class="nav-link text-white panel-link" href="#" data-section="dashboard"><i class="bi bi-speedometer2 me-2"></i>Dashboard</a>
      </li>
        <?php if (session()->get('user_role') === 'admin'): ?>
      <li class="nav-item">
        <a class="nav-link text-white panel-link" href="#" data-section="units"><i class="bi bi-building me-2"></i>Units</a>
      </li>
      <?php endif; ?>
      <li class="nav-item">
        <a class="nav-link text-white panel-link" href="#" data-section="bookings"><i class="bi bi-book me-2"></i>
        Bookings
               <?php if (session()->get('user_role') === 'admin') : ?>
        <?php if (!empty($unconfirmedAppointmentcount)): ?>
      <span class="badge bg-danger"><?= $unconfirmedAppointmentcount?></span>
    <?php endif; ?>
       <?php endif; ?>
      </a>
      </li>
    <li class="nav-item">
  <a class="nav-link text-white panel-link" href="#" data-section="Inquiries">
    <i class="bi bi-chat-dots me-2"></i>Inquiries
    <?php if (!empty($unreadCount)): ?>
      <span class="badge bg-danger"><?= $unreadCount ?></span>
    <?php endif; ?>
  </a>
</li>
      <?php if (session()->get('user_role') === 'admin'): ?>
  <li class="nav-item">
    <a class="nav-link text-white panel-link" href="#" data-section="users">
      <i class="bi bi-people me-2"></i>Manage Users
    </a>
  </li>
<?php endif; ?>
    </ul>
  </nav>

 <!-- Main Content -->

    <main class="main-content">
  <div class="container-fluid">
    <!-- Dashboard Section -->
    <div id="dashboard" class="content-section active">
        <div class="container-fluid">

      <h1>Welcome <?= esc(session('user_role')) ?></h1>
      <p>This is your dashboard.</p>
    </div>
    </div>

    <div id="users" class="content-section">
  <div class="container-fluid">
    <h1>Users</h1>
    <p>Manage system users here.</p>

    <!-- Only show "Add User" button to Owner -->
    <div class="mb-3">
      <a href="<?= base_url('/Triovista/users/create') ?>" class="btn btn-success btn-lg">
        Add User
      </a>
    </div>

    <!-- Responsive Table -->
    <div class="table-responsive">
      <table class="table table-bordered table-striped">
        <thead class="bg-dark text-white">
          <tr>
            <th>Name</th>
            <th>Email</th>
            <th>Role</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($users as $user): ?>
            <tr>
              <td><?= esc($user['name']) ?></td>
              <td><?= esc($user['email']) ?></td>
              <td><?= ucfirst(esc($user['role'])) ?></td>
              <td>
                <?php if (session()->get('user_role') === 'owner'): ?>
                  <!-- Delete Button -->
                  <a href="<?= base_url('/Triovista/users/delete/' . $user['id']) ?>" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure you want to delete this user?')">
                    Delete
                  </a>
                <?php else: ?>
                  <span class="text-muted">No Actions</span>
                <?php endif; ?>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

   <!-- Units Section -->
<div id="units" class="content-section">
  <h1>Units</h1>
  <p>Manage condo units here.</p>

  <!-- Only show "Create Unit" button to Admins -->
  <?php if (session()->get('user_role') === 'admin'): ?>
    <div class="mb-3">
      <a href="<?= base_url('/Triovista/units/create') ?>" class="btn btn-primary btn-lg">
        Create Unit
      </a>
    </div>
  <?php endif; ?>

  <!-- Responsive Table -->
  <div class="table-responsive">
    <table class="table table-bordered table-striped">
      <thead class="bg-primary text-white">
        <tr>
          <th>Unit Type</th>
          <th>Building Name</th>
          <th>Location</th>
          <th>Price</th>
          <th>Monthly Rent</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($units as $unit): ?>
          <tr>
            <td><?= esc($unit['unit_type']) ?></td>
            <td><?= esc($unit['building_name']) ?></td>
            <td><?= esc($unit['location']) ?></td>
            <td><?= number_format($unit['price'], 2) ?></td>
            <td><?= number_format($unit['monthly_rent'], 2) ?></td>
            <td>
              <?php if (session()->get('user_role') === 'admin'): ?>
                <!-- Edit Button -->
               <a href="<?= base_url('/Triovista/units/edit/' . $unit['slug']) ?>" class="btn btn-warning btn-sm">
  Edit
              </a>

                <!-- Delete Button -->
              <!-- Delete Button (Now a direct link) -->
        <a href="<?= base_url('/Triovista/units/delete/' . $unit['slug']) ?>" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure you want to delete this unit?')">
          Delete
        </a>

              <?php else: ?>
                <span class="text-muted">No Actions</span>
              <?php endif; ?>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>



</div>



   <!-- Bookings Section -->
<div id="bookings" class="content-section">
  <h1 class="fs-2 fw-bold mb-2">Bookings</h1>
  <p class="text-muted mb-4">View or assign agents here.</p>

  <?php if (session()->get('user_role') === 'agent'): ?>
  <div class="container mt-4">
    <h2 class="fs-4 fw-semibold">My Assigned Appointments</h2>

       <!-- View History Button -->
    <div class="text-end mt-3">
      <a href="<?= site_url('/Triovista/appointments/records') ?>" class="btn btn-outline-secondary btn-sm">
        View My  Records
      </a>
    </div>
    <div class="table-responsive">
      <table class="table table-striped table-bordered align-middle text-sm">
        <thead class="table-light">
          <tr>
            <th>Client Name</th>
            <th>Contact</th>
            <th>Email</th>
            <th>Preferred Date</th>
            <th>Preferred Time</th>
            <th>Status</th>
            <th>Building</th>
            <th>Confirmation Code</th>
            <th>Action</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($agentAppointments as $item): ?>
          <tr>
            <td><?= esc($item['client_name']) ?></td>
            <td><?= esc($item['contact']) ?></td>
            <td><?= esc($item['email']) ?></td>
            <td><?= esc($item['preferred_date']) ?></td>
            <td><?= esc($item['preferred_time']) ?></td>
            <td>
              <?php
                $status = $item['schedule_status'];
                $badgeClass = match($status) {
                  'pending' => 'bg-warning text-dark',
                  'confirmed' => 'bg-success',
                  'denied' => 'bg-danger',
                  default => 'bg-secondary'
                };
              ?>
              <span class="badge <?= $badgeClass ?>"><?= ucfirst($status) ?></span>
            </td>
            <td><?= esc($item['building_name']) ?></td>
            <td><?= esc($item['confirmation_code']) ?></td>
            <td>
              <?php if ($status === 'pending'): ?>
                <form action="<?= site_url('/Triovista/appointments/confirm-schedule') ?>" method="post" class="d-inline">
                  <?= csrf_field() ?>
                  <input type="hidden" name="appointment_id" value="<?= $item['cr_id'] ?>">
                  <input type="hidden" name="status" value="confirmed">
                  <button type="submit" class="btn btn-sm btn-primary">Confirm</button>
                </form>
                <form action="<?= site_url('/Triovista/appointments/confirm-schedule') ?>" method="post" class="d-inline">
                  <?= csrf_field() ?>
                  <input type="hidden" name="appointment_id" value="<?= $item['cr_id'] ?>">
                  <input type="hidden" name="status" value="denied">
                  <button type="submit" class="btn btn-sm btn-danger">Deny</button>
                </form>
              <?php else: ?>
                <span class="text-muted">Already <?= ucfirst($status) ?></span>
              <?php endif; ?>
            </td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
  <?php endif; ?>

  <?php if (session()->get('user_role') === 'admin'): ?>
  <div class="container mt-4">
    <h2 class="fs-4 fw-semibold">Appointment List</h2>
    <div class="table-responsive">
      <table class="table table-striped table-bordered align-middle text-sm">
        <thead class="table-light">
          <tr>
            <th>Client Name</th>
            <th>Contact</th>
            <th>Email</th>
            <th>Preferred Date</th>
            <th>Preferred Time</th>
            <th>Confirmation Status</th>
            <th>Building</th>
            <th>Confirmation Code</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($appointment as $item): ?>
          <tr>
            <td><?= esc($item['client_name']) ?></td>
            <td><?= esc($item['contact']) ?></td>
            <td><?= esc($item['email']) ?></td>
            <td><?= esc($item['preferred_date']) ?></td>
            <td><?= esc($item['preferred_time']) ?></td>
            <td>
              <?php
                $status = $item['confirmation_status'];
                $badgeClass = match($status) {
                  'pending' => 'bg-warning text-dark',
                  'confirmed' => 'bg-success',
                  'denied' => 'bg-danger',
                  default => 'bg-secondary'
                };
              ?>
              <span class="badge <?= $badgeClass ?>"><?= ucfirst($status) ?></span>
            </td>
            <td><?= esc($item['building_name']) ?></td>
            <td>
              <?= esc($item['confirmation_code']) ?>
            </td>
            <td>
              <?php if (empty($item['agent_id'])): ?>
                <form action="<?= site_url('/Triovista/appointments/assign-agent') ?>" method="post" class="d-inline-block me-2">
                  <?= csrf_field() ?>
                  <input type="hidden" name="appointment_id" value="<?= $item['id'] ?>">
                  <select name="agent_id" class="form-select form-select-sm mb-1" required>
                    <option value="">Assign agent...</option>
                    <?php foreach ($agents as $agent): ?>
                      <option value="<?= $agent['id'] ?>"><?= esc($agent['name']) ?></option>
                    <?php endforeach; ?>
                  </select>
                  <button type="submit" class="btn btn-sm btn-success w-100">Assign</button>
                </form>
              <?php endif; ?>

              <form action="<?= site_url('/Triovista/appointments/update-status') ?>" method="post" class="d-inline-block">
                <?= csrf_field() ?>
                <input type="hidden" name="appointment_id" value="<?= $item['id'] ?>">
                <input type="hidden" name="status" value="denied">
                <button type="submit" class="btn btn-sm btn-danger">Deny</button>
              </form>
            </td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
  <?php endif; ?>
</div>



    
<!-- Inquiries Section -->
<div id="Inquiries" class="content-section container mt-4">
  <h1>Inquiries</h1>

  <div class="table-responsive">
    <table class="table table-hover align-middle">
      <thead class="table-light">
        <tr>
          <th>Name</th>
          <th>Email</th>
          <th>Date</th>
          <th>Action</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($inquiries as $inquiry): ?>
          <tr id="row-<?= $inquiry['id'] ?>" class="<?= $inquiry['read_status'] == 'unread' ? 'fw-bold' : '' ?>">
            <td><?= esc($inquiry['name']) ?></td>
            <td><?= esc($inquiry['email']) ?></td>
            <td><?= date('M d, Y', strtotime($inquiry['created_at'])) ?></td>
            <td>
              <button 
                class="btn btn-sm btn-primary view-msg-btn" 
                data-id="<?= $inquiry['id'] ?>"
                data-name="<?= esc($inquiry['name']) ?>"
                data-email="<?= esc($inquiry['email']) ?>"
                data-message="<?= esc($inquiry['message']) ?>"
                data-bs-toggle="modal" data-bs-target="#inquiryModal">
                View
              </button>

              <?php if (session()->get('user_role') === 'admin'): ?>
                <a href="<?= site_url('/Triovista/inquiries/delete/' . $inquiry['id']) ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to delete this inquiry?')">
                  Delete
                </a>
              <?php endif; ?>
              
              <?php if ($inquiry['read_status'] == 'unread'): ?>
                <span class="badge bg-danger" id="status-<?= $inquiry['id'] ?>">Unread</span>
              <?php else: ?>
                <span class="badge bg-secondary">Read</span>
              <?php endif; ?>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>

  <!-- View Inquiry Modal -->
<div class="modal fade" id="inquiryModal" tabindex="-1" aria-labelledby="inquiryModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-scrollable"> <!-- makes modal scrollable -->
    <div class="modal-content">
      <input type="hidden" id="inquiryId">
      <div class="modal-header">
        <h5 class="modal-title" id="inquiryModalLabel">Inquiry Details</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <p><strong>Name:</strong> <span id="modalName"></span></p>
        <p><strong>Email:</strong> <span id="modalEmail"></span></p>
        <p><strong>Message:</strong></p>
        <div id="modalMessage" style="max-height: 300px; overflow-y: auto; white-space: pre-wrap;"></div>
      </div>
    </div>
  </div>
</div>

           
              

      </div>
</main>
<script src="<?= base_url('assets/js/admin_js/logout.js') ?>"></script>

  <script>
 function confirmLogout() {
    if (confirm("Are you sure you want to logout?")) {
      window.location.href = "<?= site_url('/Triovista/dashboard/logout') ?>";
    }
  }

    const links = document.querySelectorAll('.panel-link');
    const sections = document.querySelectorAll('.content-section');

    links.forEach(link => {
      link.addEventListener('click', (e) => {
        e.preventDefault();
        const sectionId = link.getAttribute('data-section');

        // Remove active from all sections
        sections.forEach(section => section.classList.remove('active'));

        // Add active to the clicked section
        const activeSection = document.getElementById(sectionId);
        if (activeSection) activeSection.classList.add('active');
      });
    });
  </script>


<script>
  document.addEventListener('DOMContentLoaded', function () {
    setTimeout(function () {
      document.querySelectorAll('.toast').forEach(function(toastEl) {
        let toast = bootstrap.Toast.getOrCreateInstance(toastEl);
        toast.hide();
      });
    }, 4000); // Hide after 4 seconds
  });
</script>


<script>
  document.addEventListener("DOMContentLoaded", function () {
    const modal = document.getElementById("inquiryModal");
    const baseUrl = "<?= site_url('Triovista/inquiries/mark-as-read') ?>";

    document.querySelectorAll(".view-msg-btn").forEach(button => {
      button.addEventListener("click", function () {
        const id = this.getAttribute("data-id");
        const name = this.getAttribute("data-name");
        const email = this.getAttribute("data-email");
        const message = this.getAttribute("data-message");

        // Fill modal fields
        document.getElementById("inquiryId").value = id;
        document.getElementById("modalName").textContent = name;
        document.getElementById("modalEmail").textContent = email;
        document.getElementById("modalMessage").textContent = message;

        // Send AJAX POST to mark as read, with ID in URL
        fetch(`${baseUrl}/${id}`, {
          method: "POST",
          headers: {
            "X-Requested-With": "XMLHttpRequest",
          }
        })
        .then(response => response.json())
        .then(data => {
          if (data.success) {
            // Update the row style and badge
            const row = document.getElementById("row-" + id);
            if(row) row.classList.remove("fw-bold");

            const badge = document.getElementById("status-" + id);
            if(badge) {
              badge.classList.remove("bg-danger");
              badge.classList.add("bg-secondary");
              badge.textContent = "Read";
            }
          } else {
            console.warn("Failed to mark inquiry as read:", data.message);
          }
        })
        .catch(error => {
          console.error('Error marking inquiry as read:', error);
        });
      });
    });
  });
</script>

</body>
</html>
