<!-- ===== HEADER ===== -->
<div class="container-fluid bg-dark text-light p-3 d-flex align-items-center justify-content-between sticky-top">
  <h5 class="mb-0 fw-bold h-font">Booking.com</h5>
  <a href="logout.php" class="btn btn-light btn-sm">Đăng xuất</a>
</div>

<!-- ===== SIDEBAR ===== -->
<div class="col-lg-2 bg-dark border-top border-3 border-secondary" id="dashboard-menu">
  <nav class="navbar navbar-expand-lg navbar-dark">
    <div class="container-fluid flex-lg-column align-items-stretch">

      <!-- Title -->
      <h4 class="mt-2 text-light">Trang quản lý</h4>

      <!-- Toggle (Mobile) -->
      <button class="navbar-toggler shadow-none" type="button" data-bs-toggle="collapse"
        data-bs-target="#adminDropdown">
        <span class="navbar-toggler-icon"></span>
      </button>

      <!-- Menu List -->
      <div class="collapse navbar-collapse flex-column align-items-stretch mt-2" id="adminDropdown">
        <ul class="nav nav-pills flex-column">

          <!-- Dashboard -->
          <li class="nav-item">
            <a class="nav-link text-white" href="dashboard.php">Bảng theo dõi</a>
          </li>

          <!-- Bookings Group -->
          <li class="nav-item">
            <button
              class="btn text-white px-3 w-100 shadow-none text-start d-flex align-items-center justify-content-between"
              type="button" data-bs-toggle="collapse" data-bs-target="#bookingLinks">
              <span>Đặt phòng</span>
              <span><i class="bi bi-caret-down-fill"></i></span>
            </button>

            <div class="collapse show px-3 small mb-1" id="bookingLinks">
              <ul class="nav nav-pills flex-column rounded border border-secondary">

              <!-- Rooms -->
          <li class="nav-item">
            <a class="nav-link text-white" href="rooms.php">Danh sách phòng</a>
          </li>
                <li class="nav-item">
                  <a class="nav-link text-white" href="new_bookings.php">Lượt đặt phòng mới</a>
                </li>

                <li class="nav-item">
                  <a class="nav-link text-white" href="refund_bookings.php">Yêu cầu hoàn tiền</a>
                </li>

                <li class="nav-item">
                  <a class="nav-link text-white" href="booking_order.php">Xác nhận thanh toán</a>
                </li>

              </ul>
            </div>
          </li>

          <!-- Users -->
          <li class="nav-item">
            <a class="nav-link text-white" href="users.php">Người dùng</a>
          </li>

          <!-- Messages -->
          <li class="nav-item">
            <a class="nav-link text-white" href="user_queries.php">Tin nhắn</a>
          </li>

          <!-- Reviews -->
          <li class="nav-item">
            <a class="nav-link text-white" href="rate_review.php">Đánh giá</a>
          </li>


          <!-- Facilities -->
          <li class="nav-item">
            <a class="nav-link text-white" href="features_facilities.php">Không gian và Tiện nghi</a>
          </li>

          <!-- Carousel -->
          <li class="nav-item">
            <a class="nav-link text-white" href="carousel.php">Trình chiếu</a>
          </li>

          <!-- Settings -->
          <li class="nav-item">
            <a class="nav-link text-white" href="settings.php">Cài đặt trang</a>
          </li>

        </ul>
      </div>

    </div>
  </nav>
</div>
