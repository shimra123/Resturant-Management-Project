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
            background-color: skyblue;
            color: black;
            padding: 10px;
            margin: 10px;
        }
        td{
            color: white;
            padding: 10px;
        }

    </style>
  </head>
  <body>
 
@include('admin.header')
@include('admin.sidebar')

<div class="page-content">
        <div class="page-header">
          <div class="container-fluid">

          <div>
            
            <h4 class="display-4 text-center">VIEW FOOD DETAILS</h4>
            <table>
                <tr class="text">
                    <th>Food Title</th>
                    <th>Details</th>
                    <th>Price</th>
                    <th>Image</th>
                    <th>Delete</th>
                    <th>Update</th>
                </tr>

                @foreach($data as $data)
                <tr>
                    <td>{{$data->title}}</td>
                    <td>{{$data->details}}</td>
                    <td>{{$data->price}}</td>
                    <td><img width="150" src="food_img/{{$data->image}}" alt=""></td>
                    <td><a class="btn btn-danger" href="{{url('delete_food', $data->id)}}" onclick="return confirm('Are you Sure to Delete this?')">Delete</a></td>
                    <td><a class="btn btn-primary" href="{{url('update_food', $data->id)}}">Update</a></td>


                </tr>
                @endforeach
            </table>
          </div>

          </div>
        </div>
    </div>
    @include('admin.js')
  </body>
</html>