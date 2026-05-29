@extends('Admin.sidebar');
@section('admin')
<!-- Content wrapper -->
          <div class="content-wrapper">
            <!-- Content -->

            <div class="container-xxl flex-grow-1 container-p-y">
              <h4 class="mb-4">Dream Nails</h4>
              <div class="row mt-4">
                <div class="col-lg-8 mb-4 order-0">
                  <div class="card">
                    <div class="d-flex align-items-end row">
                      <div class="col-sm-7">
                        <div class="card-body">
                          <h5 class="card-title text-primary">Hello! Samar Minallah! 🎉</h5>
                          <p class="mb-4">
                            You have done <span class="fw-bold">72%</span> more bookings today. Check
                            your appointment in booking table.
                          </p>
                        </div>
                      </div>
                      <div class="col-sm-5 text-center text-sm-left">
                        <div class="card-body pb-0 px-0 px-md-4">
                          <img
                            src="{{asset('admin/assets/img/illustrations/man-with-laptop-light.png')}}"
                            height="140"
                            alt="View Badge User"
                            data-app-dark-img="illustrations/man-with-laptop-dark.png"
                            data-app-light-img="illustrations/man-with-laptop-light.png"
                          />
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>

              <div class="row">
                <div class="col-xl-3 col-md-6 col-12 mb-4">
                  <div class="card h-100">
                    <div class="card-body d-flex align-items-center justify-content-between">
                      <div>
                        <small class="text-muted">Total Services</small>
                        <h3 class="mb-0">{{ $totalServices ?? '0' }}</h3>
                      </div>
                      <div class="avatar bg-primary text-white rounded-circle p-3 d-flex align-items-center justify-content-center">
                        <i class="bx bx-briefcase fs-4"></i>
                      </div>
                    </div>
                  </div>
                </div>
                <div class="col-xl-3 col-md-6 col-12 mb-4">
                  <div class="card h-100">
                    <div class="card-body d-flex align-items-center justify-content-between">
                      <div>
                        <small class="text-muted">Total Staff</small>
                        <h3 class="mb-0">{{ $totalStaff ?? '0' }}</h3>
                      </div>
                      <div class="avatar bg-success text-white rounded-circle p-3 d-flex align-items-center justify-content-center">
                        <i class="bx bx-user fs-4"></i>
                      </div>
                    </div>
                  </div>
                </div>
                <div class="col-xl-3 col-md-6 col-12 mb-4">
                  <div class="card h-100">
                    <div class="card-body d-flex align-items-center justify-content-between">
                      <div>
                        <small class="text-muted">Total Bookings</small>
                        <h3 class="mb-0">{{ $totalBookings ?? '0' }}</h3>
                      </div>
                      <div class="avatar bg-warning text-white rounded-circle p-3 d-flex align-items-center justify-content-center">
                        <i class="bx bx-calendar-check fs-4"></i>
                      </div>
                    </div>
                  </div>
                </div>
                <div class="col-xl-3 col-md-6 col-12 mb-4">
                  <div class="card h-100">
                    <div class="card-body d-flex align-items-center justify-content-between">
                      <div>
                        <small class="text-muted">Total Time Slots</small>
                        <h3 class="mb-0">{{ $totalTimeSlots ?? '0' }}</h3>
                      </div>
                      <div class="avatar bg-info text-white rounded-circle p-3 d-flex align-items-center justify-content-center">
                        <i class="bx bx-time fs-4"></i>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
@endsection