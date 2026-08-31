@extends('admin.layouts.app')
@section('content')
<main class="app-main">
  <div class="app-content-header">
    <div class="container-fluid">
      <div class="row">
        <div class="col-sm-6">
          <h3 class="mb-0">Units</h3>
        </div>
        <div class="col-sm-6 text-end">
            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addUnitModal">Add New Unit</button>
        </div>
      </div>
    </div>
  </div>

  <div class="app-content">
    <div class="container-fluid">
      <div class="row">
        <div class="col-12">
          @include('admin.layouts._message')
          <div class="card card-primary card-outline shadow-sm mb-4">
            <div class="card-body p-0">
              <table class="table table-striped table-hover">
                <thead>
                  <tr>
                    <th>ID</th>
                    <th>Unit Name</th>
                    <th>Short Name</th>
                    <th>Created At</th>
                    <th class="text-end">Action</th>
                  </tr>
                </thead>
                <tbody>
                  @foreach($getRecord as $value)
                  <tr>
                    <td>{{ $value->id }}</td>
                    <td>{{ $value->name }}</td>
                    <td>{{ $value->short_name }}</td>
                    <td>{{ date('d-m-Y', strtotime($value->created_at)) }}</td>
                    <td class="text-end">
                      <button class="btn btn-sm btn-info text-white" data-bs-toggle="modal" data-bs-target="#editUnitModal{{ $value->id }}"><i class="bi bi-pencil"></i></button>
                      <form action="{{ route('admin.unit.destroy', $value->id) }}" method="post" style="display:inline;">
                          @csrf
                          <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to delete this unit?')"><i class="bi bi-trash"></i></button>
                      </form>
                    </td>
                  </tr>

                  <!-- Edit Modal -->
                  <div class="modal fade" id="editUnitModal{{ $value->id }}" tabindex="-1" aria-hidden="true">
                    <div class="modal-dialog">
                        <div class="modal-content">
                        <form action="{{ route('admin.unit.update', $value->id) }}" method="post">
                            @csrf
                            <div class="modal-header">
                                <h5 class="modal-title">Edit Unit</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body text-start">
                                <div class="mb-3">
                                    <label class="form-label">Unit Name <span class="text-danger">*</span></label>
                                    <input type="text" name="name" value="{{ $value->name }}" class="form-control" required placeholder="e.g. Kilogram">
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Short Name</label>
                                    <input type="text" name="short_name" value="{{ $value->short_name }}" class="form-control" placeholder="e.g. KG">
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                <button type="submit" class="btn btn-primary">Update</button>
                            </div>
                        </form>
                        </div>
                    </div>
                  </div>
                  @endforeach
                </tbody>
              </table>
              <div class="p-3">
                  {{ $getRecord->links() }}
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</main>

<!-- Add Modal -->
<div class="modal fade" id="addUnitModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <form action="{{ route('admin.unit.store') }}" method="post">
          @csrf
          <div class="modal-header">
              <h5 class="modal-title">Add Unit</h5>
              <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body">
              <div class="mb-3">
                  <label class="form-label">Unit Name <span class="text-danger">*</span></label>
                  <input type="text" name="name" class="form-control" required placeholder="e.g. Kilogram">
              </div>
              <div class="mb-3">
                  <label class="form-label">Short Name</label>
                  <input type="text" name="short_name" class="form-control" placeholder="e.g. KG">
              </div>
          </div>
          <div class="modal-footer">
              <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
              <button type="submit" class="btn btn-primary">Submit</button>
          </div>
      </form>
    </div>
  </div>
</div>
@endsection
