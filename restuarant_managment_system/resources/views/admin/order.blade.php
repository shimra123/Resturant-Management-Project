<!DOCTYPE html>
<html>
  <head> 
    @include('admin.css')
    <style>
        table{
            border: 1px solid skyblue;
            margin: auto;
            width: 1000px;
        }
        th{
            background-color: #aa2e19ff;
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

            <h4 class="display-4 text-center">ORDER DETAILS</h4>

              <table>
                <tr>
                    <th>Customer Name</th>
                    <th>Email</th>
                    <th>Phone Number</th>
                    <th>Address</th>
                    <th>Food Title</th>
                    <th>Food Quantity</th>
                    <th>Price</th>
                    <th>Food Image</th>
                    <th>Delivery Status</th>
                    <th>Change Status</th>
                </tr>

                @foreach($data as $data)
                <tr>
                    <td>{{$data->name}}</td>
                    <td>{{$data->email}}</td>
                    <td>{{$data->phone}}</td>
                    <td>{{$data->address}}</td>
                    <td>{{$data->title}}</td>
                    <td>{{$data->quantity}}</td>
                    <td>{{$data->price}}</td>
                    <td><img src="food_img/{{$data->image}}" width="80"></td>
                    <td>{{$data->delivary_status}}</td>
                    <td>
                        <a onclick="return confirm('Are yu sure to chang this ?')" href="{{url('on_the_way',$data->id)}}" class="btn btn-outline-info btn-sm btn-block">On the way</a>
                        <a onclick="return confirm('Are yu sure to chang this ?')" href="{{url('delivered',$data->id)}}" class="btn btn-outline-success btn-sm btn-block">Delivered</a>
                        <a onclick="return confirm('Are yu sure to chang this ?')" href="{{url('canceled',$data->id)}}" class="btn btn-outline-danger btn-sm btn-block">Canceled</a>
                    </td>
                </tr>
                @endforeach
              </table>

            </div>
          </div>
        </div>
        @include('admin.js')
    </body>
</html>