{{-- <!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
</head>
<body>
        Hello
        <h3>Role- {{Auth::user()->role}}</h3>
        <form action="{{route('logout')}}" method="POST">
        @csrf
        <input type="submit" value="Log out">
        </form>
</body>
</html> --}}
@extends('admin.layouts.master')
 @section('title','Category List Page')
@section('content')
          <!-- MAIN CONTENT-->
          <div class="main-content">
            <div class="section__content section__content--p30">
                <div class="container-fluid">
                    <div class="col-md-12">
                        <!-- DATA TABLE -->
                        <div class="table-data__tool">
                            <div class="table-data__tool-left">
                                <div class="overview-wrap">
                                    <h2 class="title-1">Category List</h2>

                                </div>
                            </div>
                            <div class="table-data__tool-right">
                                <a href="{{route('category#createPage')}}">
                                    <button class="au-btn au-btn-icon au-btn--blue au-btn--small">
                                        <i class="fa-solid fa-plus"></i>add category
                                    </button>
                                </a>
                            </div>
                        </div>
                        {{-- @if (session('createSuccess'))
                        <div class="col-4 offset-8">
                            <div class="alert alert-success alert-dismissible fade show" role="alert">
                                <i class="fa-solid fa-check"></i><strong>Holy Moly!</strong> {{session('createSuccess')}}
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                              </div>
                        </div>
                        @endif --}}
                        @if (session('deleteSuccess'))
                        <div class="col-4 offset-8">
                            <div class="alert alert-success alert-dismissible fade show" role="alert">
                                <i class="fa-regular fa-circle-xmark mx-2"></i>{{session('deleteSuccess')}}
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                              </div>
                        </div>
                        @endif
                      <div class="row">
                        <div class="col-3">
                            <h4 class="text-secondary">Search Key : <span class="text-success">{{request('key')}}</span></h4>
                        </div>

                        <div class="mb-3 col-3 offset-6">

                                <form action="{{route('category#list')}}" method="GET">
                                    @csrf
                                    <div class="d-flex">
                                    <input type="text" name="key" class="form-control" placeholder="Search..." value="{{request('key')}}">
                                    <button class="btn btn-dark text-white" type="submit">
                                        <i class="fa-solid fa-magnifying-glass"></i>
                                        <div class="row">
                                    </button>

                            </div>
                                </form>
                        </div>
                      </div>
                      <div class="col-12 row my-2">
                        <div class="col-2 offset-10 bg-white shadow-sm p-2 text-center">
                            <h3 class="">Total-{{$categories->total()}}</h3>
                        </div>
                      </div>
                        @if (count($categories)!=0)
                        <div class="table-responsive table-responsive-data2">
                            <table class="table table-data2 text-center">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Category Name</th>
                                        <th>Created Date</th>
                                        <th></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($categories as $category)
                                    <tr class="tr-shadow">
                                        <td>{{$category->id}}</td>
                                        <td class="col-6">{{$category->name}}</td>
                                        <td>{{$category->created_at->timezone('Asia/Yangon')->format('F j, Y \\a\\t g:i A')}}</td>
                                       <td>
                                        <div class="table-data-feature">
                                            {{-- <button class="item" data-toggle="tooltip" data-placement="top" title="View">
                                                <i class="fa-solid fa-eye"></i>
                                            </button> --}}

                                            <a href="{{route('category#edit',$category->id)}}">
                                                <button class="item" data-toggle="tooltip" data-placement="top" title="Edit">
                                                    <i class="fa-solid fa-pen-to-square"></i>
                                                </button>
                                            </a>
                                          <a href="{{route('category#delete',$category->id)}}">
                                            <button class="item" data-toggle="tooltip" data-placement="top" title="Delete">
                                                <i class="fa-solid fa-trash-can"></i>
                                            </button>
                                          </a>
                                        </div>
                                        </td>
                                    </tr>
                                    @endforeach

                                </tbody>
                            </table>
                            <div class="mt-3">
                                {{$categories->links()}}
                                {{-- {{$categories->appends(request()->query())->links()}} --}}
                            </div>
                        </div>
                        @else
                        <h3 class="text-center text-info mt-5">There is no Categories for U.</h3>
                        @endif
                        <!-- END DATA TABLE -->
                    </div>
                </div>
            </div>
        </div>
        <!-- END MAIN CONTENT-->
@endsection
