@extends('layout.master_layout')


@section('body')

<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">Dashboard</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="{{ route('home') }}">Dashboard</a></li>
                        <li class="breadcrumb-item active">Home</li>
                    </ol>
                </div>
             </div>
         </div>
     </div>
    <!-- /.content-header -->

    <!-- Main content -->
    <div class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12">
                    @if (session ('success'))
                        <div class="alert alert-success" style="font-size: 10pt;">
                            <i class="fas fa-check"></i> {{ session('success') }}
                        </div>
                    @endif
                </div>
            </div>
            <div class="row">
                <div class="col-lg-3 col-6">
                    <div class="small-box bg-success">
                        <div class="inner">
                                <p>Create Form</p>
                                    </div>
                            <div class="icon" style="display: flex; justify-content: center; align-items: center; width: 40px; height: 40px; border-radius: 20%;">
                                <i class="nav-icon fas fa-solid fa-clipboard"></i>
                            </div>
                        <a href="{{ route('formRead') }}" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
                    </div>
                        </div>
                            <div class="col-lg-3 col-6">
                                <div class="small-box bg-warning">
                                    <div class="inner">
                                    <p>View Results</p>
                                </div>
                            <div class="icon" style="display: flex; justify-content: center; align-items: center; width: 40px; height: 40px; border-radius: 20%;">
                                <i class="nav-icon fas fa-clipboard-list"></i>
                        </div>
                            <a href="{{ route('reportRead') }}" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection