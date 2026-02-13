@extends('layouts.app')

@section('content')

<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="">
    <meta name="author" content="Mark Otto, Jacob Thornton, and Bootstrap contributors">
    <meta name="generator" content="Hugo 0.84.0">
    <title>Dashboard Template · Bootstrap v5.0</title>

    <link rel="canonical" href="https://getbootstrap.com/docs/5.0/examples/dashboard/">

    <!-- Bootstrap core CSS -->
<link href="/docs/5.0/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">

    <!-- Favicons -->
<link rel="apple-touch-icon" href="/docs/5.0/assets/img/favicons/apple-touch-icon.png" sizes="180x180">
<link rel="icon" href="/docs/5.0/assets/img/favicons/favicon-32x32.png" sizes="32x32" type="image/png">
<link rel="icon" href="/docs/5.0/assets/img/favicons/favicon-16x16.png" sizes="16x16" type="image/png">
<link rel="manifest" href="/docs/5.0/assets/img/favicons/manifest.json">
<link rel="mask-icon" href="/docs/5.0/assets/img/favicons/safari-pinned-tab.svg" color="#7952b3">
<link rel="icon" href="/docs/5.0/assets/img/favicons/favicon.ico">
<meta name="theme-color" content="#7952b3">

    <style>
      .bd-placeholder-img {
        font-size: 1.125rem;
        text-anchor: middle;
        -webkit-user-select: none;
        -moz-user-select: none;
        user-select: none;
      }

      @media (min-width: 768px) {
        .bd-placeholder-img-lg {
          font-size: 3.5rem;
        }
      }
    </style>

    
    <!-- Custom styles for this template -->
    <link href="dashboard.css" rel="stylesheet">
  </head>
  <body>
    
<header class="navbar navbar-dark sticky-top bg-dark flex-md-nowrap p-0 shadow">
  <a class="navbar-brand col-md-3 col-lg-2 me-0 px-3" href="#">GoCheck</a>
  <button class="navbar-toggler position-absolute d-md-none collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#sidebarMenu" aria-controls="sidebarMenu" aria-expanded="false" aria-label="Toggle navigation">
    <span class="navbar-toggler-icon"></span>
  </button>
  <input class="form-control form-control-dark w-100" type="text" placeholder="Search" aria-label="Search">
  <div class="navbar-nav">
    <div class="nav-item text-nowrap">
      <a class="nav-link px-3" href="#">Search</a>
    </div>
  </div>
</header>

<div class="container-fluid">
  <div class="row">
    <nav id="sidebarMenu" class="col-md-3 col-lg-2 d-md-block bg-light sidebar collapse">
      <div class="position-sticky pt-3">
        <ul class="nav flex-column">
          <li class="nav-item">
            <a class="nav-link active" aria-current="page" href="{{ route('admin.users.index') }}">
              <span data-feather="home"></span>
              Dashboard
            </a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="#">
              <span data-feather="file"></span>
              Users
            </a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="#">
              <span data-feather="shopping-cart"></span>
              Maintenance Log
            </a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="{{ route('inspection.index')}}">
              <span data-feather="users"></span>
              Inspections
            </a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="{{ route('site.index')}}">
              <span data-feather="bar-chart-2"></span>
              Sites
            </a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="{{ route('accident.index')}}">
              <span data-feather="layers"></span>
              Accidents
            </a>
          </li>
             <li class="nav-item">
            <a class="nav-link" href="{{ route('equipment.index')}}">
              <span data-feather="layers"></span>
              Equipments
            </a>
          </li>
        </ul>

        <h6 class="sidebar-heading d-flex justify-content-between align-items-center px-3 mt-4 mb-1 text-muted">
          <span>Saved reports</span>
          <a class="link-secondary" href="#" aria-label="Add a new report">
            <span data-feather="plus-circle"></span>
          </a>
        </h6>
        <ul class="nav flex-column mb-2">
          <li class="nav-item">
            <a class="nav-link" href="#">
              <span data-feather="file-text"></span>
              Current month
            </a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="#">
              <span data-feather="file-text"></span>
              Last quarter
            </a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="#">
              <span data-feather="file-text"></span>
              Social engagement
            </a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="#">
              <span data-feather="file-text"></span>
              Year-end sale
            </a>
          </li>
        </ul>
      </div>
    </nav>
          <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
      <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
        <h1 class="h2">Dashboard</h1>
        <div class="btn-toolbar mb-2 mb-md-0">
          <div class="btn-group me-2">
            <button type="button" class="btn btn-sm btn-outline-secondary">Share</button>
            <button type="button" class="btn btn-sm btn-outline-secondary">Export</button>
            @role('admin|site_engineer')
                <a href="{{ route('equipment.create') }}" class="btn btn-primary">Create Equipment</a>
            @endrole

          </div>
          <button type="button" class="btn btn-sm btn-outline-secondary dropdown-toggle">
            <span data-feather="calendar"></span>
            This week
          </button>
        </div>
      </div>
      <h2>Section title</h2>
      <div class="table-responsive">
        <table class="table table-striped table-sm">
          <thead>
            <tr>
              <th scope="col">Serial number</th>
              <th scope="col"> Name</th>
              <th scope="col">Site</th>
              <th scope="col">Category</th>
              <th scope="col">Condition</th>
               <th scope="col">Status</th>
               <th scope="col">Action</th>
            </tr>
          </thead>
          <tbody>
        @foreach ($equipments as $equipment )
            <tr>
              <td>{{$equipment->serial_number}}</td>
              <td>{{$equipment->name}}</td>
              <td>{{$equipment->site->site_name}}</td>
               <td>{{$equipment->category}}</td>
              <td>{{ $equipment->conditions }}</td>
              <td>{{ $equipment->status }}</td>
              <td>
                    <!-- Edit Button -->
    <button type="button"
        class="btn btn-primary"
        data-bs-toggle="modal"
        data-bs-target="#editUserModal{{ $equipment->id }}">
        Edit
    </button>

    <!-- Modal -->
    <div class="modal fade" id="editUserModal{{ $equipment->id }}" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                {{-- Validation Errors --}}
                  @if ($errors->any())
                      <div class="alert alert-danger">
                          <ul class="mb-0">
                              @foreach ($errors->all() as $error)
                                  <li>{{ $error }}</li>
                              @endforeach
                          </ul>
                      </div>
                  @endif
                <form action="{{ route('equipment.update', $equipment->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="modal-header">
                        <h5 class="modal-title">Edit User</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>

                    <div class="modal-body">
                        <!-- Name -->
                        <div class="mb-3">
                            <label class="form-label">Equipment Name</label>
                            <input
                                type="text"
                                name="name"
                                class="form-control"
                                value="{{ old('name', $equipment->name) }}">
                        </div>

                        <!-- Email -->
                        <div class="mb-3">
                            <label class="form-label">Category</label>
                            <select name="category" class="form-control" required>
                                  <option value="">-- Select Category --</option>
                                  <option value="heavy" {{ old('category', $equipment->category) == 'heavy' ? 'selected' : '' }}>Heavy</option>
                                  <option value="light" {{ old('category', $equipment->category) == 'light' ? 'selected' : '' }}>Light</option>
                                  <option value="vehicle" {{ old('category', $equipment->category) == 'vehicle' ? 'selected' : '' }}>Vehicle</option>
                              </select>
                        </div>
                        {{-- Serial Number --}}
                         <div class="mb-3">
                            <label class="form-label">Serial Number</label>
                            <input 
                                type="text" 
                                name="serial_number" 
                                class="form-control"
                                value="{{ old('serial_number', $equipment->serial_number) }}"
                            >
                        </div>
                          {{-- Condition --}}
                        <div class="mb-3">
                            <label class="form-label">Condition</label>
                            <select name="conditions" class="form-control">
                                <option value="">-- Select Condition --</option>
                                <option value="good" {{ old('condition', $equipment->conditions) == 'good' ? 'selected' : '' }}>Good</option>
                                <option value="fair" {{ old('condition', $equipment->conditions) == 'fair' ? 'selected' : '' }}>Fair</option>
                                <option value="bad" {{ old('condition', $equipment->conditions) == 'bad' ? 'selected' : '' }}>Bad</option>
                            </select>
                        </div>
                         {{-- Status --}}
                        <div class="mb-3">
                            <label class="form-label">Status</label>
                            <select name="status" class="form-control">
                                <option value="">-- Select Status --</option>
                                <option value="active" {{ old('status', $equipment->status) == 'active' ? 'selected' : '' }}>Active</option>
                                <option value="under_maintenance" {{ old('status', $equipment->status) == 'under_maintenance' ? 'selected' : '' }}>Under Maintenance</option>
                                <option value="faulty" {{ old('status',  $equipment->status) == 'faulty' ? 'selected' : '' }}>Faulty</option>
                            </select>
                        </div>
                           {{-- Site --}}
                      <div class="mb-3">
                          <label class="form-label">Site</label>
                         <select name="site_id" class="form-control" required>
                          <option value="">-- Select Site --</option>
                          @foreach ($sites as $site)
                              <option 
                                  value="{{ $site->id }}" 
                                  {{ (old('site_id', $equipment->site_id ?? '') == $site->id) ? 'selected' : '' }}
                              >
                                  {{ $site->site_name }}
                              </option>
                          @endforeach
                      </select>
                      </div>
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary">Save changes</button>
                    </div>
                </form>

            </div>
        </div>
    </div>
</td>       
<td>
                        <form action="{{ route('equipment.destroy', $equipment->id) }}"
                              method="POST"
                              onsubmit="return confirm('Are you sure you want to delete this User?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-secondary">
                             Delete
                            </button>
                        </form>
                   
              </td>
            </tr>
             @endforeach
          </tr>
          </tbody>
        </table>
      </div>
    </main>
  </div>
</div>

    <script src="/docs/5.0/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>

      <script src="https://cdn.jsdelivr.net/npm/feather-icons@4.28.0/dist/feather.min.js" integrity="sha384-uO3SXW5IuS1ZpFPKugNNWqTZRRglnUJK6UAZ/gxOX80nxEkN9NcGZTftn6RzhGWE" crossorigin="anonymous"></script><script src="https://cdn.jsdelivr.net/npm/chart.js@2.9.4/dist/Chart.min.js" integrity="sha384-zNy6FEbO50N+Cg5wap8IKA4M/ZnLJgzc6w2NqACZaK0u0FXfOWRRJOnQtpZun8ha" crossorigin="anonymous"></script><script src="dashboard.js"></script>
  </body>
</html>

@endsection
