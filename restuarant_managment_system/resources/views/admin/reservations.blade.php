<!DOCTYPE html>
<html>
  <head> 
    @include('admin.css')
    <style>
        table{
            border: 1px solid skyblue;
            margin: auto;
            width: 1000px;
            margin-top: 25px;
        }
        th{
            background-color: #ea5959ff;
            color: white;
            font-weight: bold;
            padding: 10px;
            text-align: center;
        }
        td{
            color: white;
            padding: 10px;
            text-align: center;
            font-size: smaller;
        }
    </style>
  </head> 
    <body>
  
      @include('admin.header')
      @include('admin.sidebar')
        <div class="page-content">
          <div class="page-header">
            <div class="container-fluid">

            <h4 class="display-4 text-center">RESERVATION DETAILS</h4>

              <table>
                <tr>
                    <th>Phone Number</th>
                    <th>Number of Guests</th>
                    <th>Date</th>
                    <th>Time</th>
                </tr>
                @foreach($booking as $booking)
                <tr>
                    <td>{{$booking->phone}}</td>
                    <td>{{$booking->guest}}</td>
                    <td>{{$booking->date}}</td>
                    <td>{{$booking->time}}</td>
                </tr>
                @endforeach
              </table>

            </div>
          </div>
        </div>
        @include('admin.js')
    </body>
</html>