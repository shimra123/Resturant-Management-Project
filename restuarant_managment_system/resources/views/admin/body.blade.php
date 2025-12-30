
            <h4 class="display-4 text-center">DASHBOARD</h4>
          </div>
        </div>
        <section class="no-padding-top no-padding-bottom">
  <div class="container-fluid">
    <div class="row row-spacing">
      <!-- First Column -->
      <div class="col-md-6 col-sm-6">
        <div class="statistic-block block">
          <div class="progress-details d-flex align-items-end justify-content-between">
            <div class="title">
              <div class="icon"><i class="icon-user-1"></i></div>Total Users
            </div>
            <div class="number dashtext-1">{{$total_user}}</div>
          </div>
          <div class="progress progress-template">
            <div role="progressbar" style="width: 30%" aria-valuenow="30" aria-valuemin="0" aria-valuemax="100" class="progress-bar progress-bar-template dashbg-1"></div>
          </div>
        </div>
      </div>

      <!-- Second Column -->
      <div class="col-md-6 col-sm-6">
        <div class="statistic-block block">
          <div class="progress-details d-flex align-items-end justify-content-between">
            <div class="title">
              <div class="icon"><i class="icon-contract"></i></div>Total Foods
            </div>
            <div class="number dashtext-2">{{$total_food}}</div>
          </div>
          <div class="progress progress-template">
            <div role="progressbar" style="width: 70%" aria-valuenow="70" aria-valuemin="0" aria-valuemax="100" class="progress-bar progress-bar-template dashbg-2"></div>
          </div>
        </div>
      </div>
    </div> <!-- End First Row -->

    <div class="row row-spacing">
      <!-- Third Column -->
      <div class="col-md-6 col-sm-6">
        <div class="statistic-block block">
          <div class="progress-details d-flex align-items-end justify-content-between">
            <div class="title">
              <div class="icon"><i class="icon-paper-and-pencil"></i></div>Total Orders
            </div>
            <div class="number dashtext-3">{{$total_order}}</div>
          </div>
          <div class="progress progress-template">
            <div role="progressbar" style="width: 55%" aria-valuenow="55" aria-valuemin="0" aria-valuemax="100" class="progress-bar progress-bar-template dashbg-3"></div>
          </div>
        </div>
      </div>

      <!-- Fourth Column -->
      <div class="col-md-6 col-sm-6">
        <div class="statistic-block block">
          <div class="progress-details d-flex align-items-end justify-content-between">
            <div class="title">
              <div class="icon"><i class="icon-writing-whiteboard"></i></div>No.Orders Delivered
            </div>
            <div class="number dashtext-4">{{$total_delivered}}</div>
          </div>
          <div class="progress progress-template">
            <div role="progressbar" style="width: 35%" aria-valuenow="35" aria-valuemin="0" aria-valuemax="100" class="progress-bar progress-bar-template dashbg-4"></div>
          </div>
        </div>
      </div>
    </div> <!-- End Second Row -->
  </div>
</section>

        

              
        
        