<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>
   
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                   
                    <div class="container">
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h4>Company Data Show</h4>
                    @if (session('status'))
                <h6 class="alert alert-success">{{ session('status') }}</h6>
            @endif
                </div>
                <div class="row">
                <div class="col-md-10  float-right"></div>
                <div class="col-md-2  float-right" style="    margin-top: 20PX;">
                    <a href="{{url('companies/create')}}" class="btn btn-primary btn-sm float-right" >Add Company</a></div>
                    </div>
                <div class="card-body">

                    <table class="table table-bordered table-striped">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Name</th>
                               
                                <th>address</th>
                                <th>industry</th>
                                <th>Edit</th>
                                <th>Delete</th>
                            </tr>
                        </thead>
                        <tbody>
                       
                        @php $a = 1; @endphp 
                        @foreach($companies as $company)
                      
                            <tr>
                                <td> {{$a}}</td>
                                <td>{{ $company->companyname }}</td>
                                <td>{{ $company->address }}</td>
                                <td>{{ $company->industry }}</td>
                                
                                <td>
                                 
                                    <a href="{{ url('editcompany/'.$company->id) }}"><span class="badge btn-primary bg-success">Edit</span></a>

                                </td>
                                <td>
                                @if($company->status === 'active')
                                <a href="{{ url('company/status/'.$company->id) }}" class="">  <span class="badge bg-success">Active</span></a>
                @else
                <a href="{{ url('company/status/'.$company->id) }}" class="">  <span class="badge bg-danger">Inactive</span></a>
                @endif

                                    
                                </td>
                            </tr>
                            @php $a++; @endphp 
                            @endforeach
                        </tbody>
                    </table>

                </div>
            </div>
        </div>
    </div>
</div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
