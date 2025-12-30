<!DOCTYPE html>
<html>
  <head> 
    @include('admin.css')
    <style>
        label{
            display: inline-block;
            width: 200px;
            color: white;
        }
        .div_deg{
            padding: 10px;
        }
        .rounded-input {
        border: 1px solid #ccc;
        padding: 8px;
        border-radius: 10px;
        outline: none;
        resize: none;
        }
        .rounded-input:focus {
          border-color: #ff0d00ff;
          box-shadow: 0 0 5px #ff000055;
        }
    </style>
  </head> 
  <body>
 
@include('admin.header')
@include('admin.sidebar')

<div class="page-content">
        <div class="page-header">
          <div class="container-fluid">

          <h4 class="display-4 text-center">ADD FOOD DETAILS</h4>

          <form action="{{url('upload_food')}}" method="post" enctype="multipart/form-data">
            @csrf
                <div class="div_deg">
                    <label for="">Food title</label>
                    <input type="text" name="title" class="rounded-input" required>
                </div>
                
                <div class="div_deg">
                    <label for="">Food details</label>
                    <textarea name="details" cols="50" rows="5"></textarea class="rounded-input" required>
                </div>

                <div class="div_deg">
                    <label for="">Food Price</label>
                    <input type="text" name="Price" class="rounded-input" required>
                </div>

                <div class="div_deg">
                    <label for="">Image</label>
                    <input type="file" name="image" required>
                </div>

                <div class="div_deg">
                    <input type="submit" value="Add Food" class="btn btn-warning" class="rounded-input" required>
                </div>
          </form>
          </div>
        </div>
    </div>
    @include('admin.js')
  </body>
</html>