@extends('layouts.master')

@section('title', 'Digital Library | SRGI College of Pharmacy')

@section('content')
<div class="row column_title">
   <div class="col-md-12">
      <div class="page_title d-flex justify-content-between align-items-center">
         <h2>Central &amp; Digital Pharmacy Library</h2>
         <button class="btn btn-primary btn-sm" data-toggle="modal" data-target="#addBookModal">
            <i class="fa-solid fa-plus mr-1"></i> Add Book / E-Resource
         </button>
      </div>
   </div>
</div>

<div class="card-panel">
   <div class="table-responsive">
      <table class="table table-bordered table-hover datatable">
         <thead class="thead-dark">
            <tr>
               <th>Barcode / ISBN</th>
               <th>Book Title &amp; Author</th>
               <th>Program</th>
               <th>Copies (Avail / Total)</th>
               <th>Shelf / Digital</th>
               <th>Action</th>
            </tr>
         </thead>
         <tbody>
            @foreach($books as $book)
               <tr>
                  <td><code>{{ $book->barcode }}</code><br><small>{{ $book->isbn ?? '-' }}</small></td>
                  <td><strong>{{ $book->title }}</strong><br><small class="text-muted">{{ $book->author ?? '-' }} ({{ $book->publisher ?? '-' }})</small></td>
                  <td>{{ $book->course->short_name ?? 'All' }}</td>
                  <td><strong>{{ $book->available_copies }}</strong> / {{ $book->total_copies }}</td>
                  <td>
                     {{ $book->shelf_location ?? '-' }}
                     @if($book->is_digital)
                        <span class="badge badge-success ml-1">Digital</span>
                     @endif
                  </td>
                  <td>
                     <div class="d-flex" style="gap:6px;">
                        <button type="button"
                                class="btn btn-outline-primary btn-sm edit-book-btn"
                                data-toggle="modal"
                                data-target="#editBookModal"
                                data-action="{{ route('admin.library.update', $book) }}"
                                data-title="{{ $book->title }}"
                                data-author="{{ $book->author }}"
                                data-publisher="{{ $book->publisher }}"
                                data-isbn="{{ $book->isbn }}"
                                data-total="{{ $book->total_copies }}"
                                data-avail="{{ $book->available_copies }}"
                                data-shelf="{{ $book->shelf_location }}"
                                data-course="{{ $book->course_id }}"
                                data-digital="{{ $book->is_digital ? '1' : '0' }}"
                                data-url="{{ $book->digital_url }}">
                           <i class="fa-solid fa-pen"></i>
                        </button>
                        <form action="{{ route('admin.library.destroy', $book) }}" method="POST" onsubmit="return confirm('Delete book?');">
                           @csrf @method('DELETE')
                           <button type="submit" class="btn btn-danger btn-sm" title="Delete"><i class="fa-solid fa-trash"></i></button>
                        </form>
                     </div>
                  </td>
               </tr>
            @endforeach
         </tbody>
      </table>
   </div>
</div>

<div class="modal fade" id="addBookModal" tabindex="-1">
   <div class="modal-dialog">
      <form class="modal-content" action="{{ route('admin.library.store') }}" method="POST">
         @csrf
         <div class="modal-header"><h5 class="modal-title">Add Library Book</h5><button type="button" class="close" data-dismiss="modal">&times;</button></div>
         <div class="modal-body">
            <div class="form-group"><label>Book Title *</label><input type="text" name="title" class="form-control" required></div>
            <div class="form-row">
               <div class="form-group col-md-6"><label>Author</label><input type="text" name="author" class="form-control"></div>
               <div class="form-group col-md-6"><label>Publisher</label><input type="text" name="publisher" class="form-control"></div>
            </div>
            <div class="form-row">
               <div class="form-group col-md-4"><label>ISBN</label><input type="text" name="isbn" class="form-control"></div>
               <div class="form-group col-md-4"><label>Copies *</label><input type="number" name="total_copies" class="form-control" value="10" required></div>
               <div class="form-group col-md-4"><label>Shelf</label><input type="text" name="shelf_location" class="form-control" placeholder="Rack A-2"></div>
            </div>
            <div class="form-group"><label>Program</label>
               <select name="course_id" class="form-control">
                  <option value="">All Programs</option>
                  @foreach($courses as $c)<option value="{{ $c->id }}">{{ $c->short_name }}</option>@endforeach
               </select>
            </div>
            <div class="form-group form-check">
               <input type="checkbox" name="is_digital" value="1" class="form-check-input" id="isDigitalCheck">
               <label class="form-check-label" for="isDigitalCheck">Available in Digital Library</label>
            </div>
            <div class="form-group"><label>E-Book / Journal URL</label><input type="url" name="digital_url" class="form-control"></div>
         </div>
         <div class="modal-footer"><button type="submit" class="btn btn-primary">Save Book</button></div>
      </form>
   </div>
</div>

<div class="modal fade" id="editBookModal" tabindex="-1">
   <div class="modal-dialog">
      <form id="editBookForm" class="modal-content" action="" method="POST">
         @csrf @method('PUT')
         <div class="modal-header"><h5 class="modal-title">Edit Library Book</h5><button type="button" class="close" data-dismiss="modal">&times;</button></div>
         <div class="modal-body">
            <div class="form-group"><label>Book Title *</label><input type="text" name="title" id="ebkTitle" class="form-control" required></div>
            <div class="form-row">
               <div class="form-group col-md-6"><label>Author</label><input type="text" name="author" id="ebkAuthor" class="form-control"></div>
               <div class="form-group col-md-6"><label>Publisher</label><input type="text" name="publisher" id="ebkPublisher" class="form-control"></div>
            </div>
            <div class="form-row">
               <div class="form-group col-md-4"><label>ISBN</label><input type="text" name="isbn" id="ebkIsbn" class="form-control"></div>
               <div class="form-group col-md-4"><label>Total *</label><input type="number" name="total_copies" id="ebkTotal" class="form-control" required></div>
               <div class="form-group col-md-4"><label>Available</label><input type="number" name="available_copies" id="ebkAvail" class="form-control"></div>
            </div>
            <div class="form-row">
               <div class="form-group col-md-6"><label>Shelf</label><input type="text" name="shelf_location" id="ebkShelf" class="form-control"></div>
               <div class="form-group col-md-6"><label>Program</label>
                  <select name="course_id" id="ebkCourse" class="form-control">
                     <option value="">All Programs</option>
                     @foreach($courses as $c)<option value="{{ $c->id }}">{{ $c->short_name }}</option>@endforeach
                  </select>
               </div>
            </div>
            <div class="form-group form-check">
               <input type="checkbox" name="is_digital" value="1" class="form-check-input" id="ebkDigital">
               <label class="form-check-label" for="ebkDigital">Available in Digital Library</label>
            </div>
            <div class="form-group"><label>E-Book / Journal URL</label><input type="url" name="digital_url" id="ebkUrl" class="form-control"></div>
         </div>
         <div class="modal-footer"><button type="submit" class="btn btn-primary">Save Changes</button></div>
      </form>
   </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
   document.querySelectorAll('.edit-book-btn').forEach(function (btn) {
      btn.addEventListener('click', function () {
         document.getElementById('editBookForm').action = btn.getAttribute('data-action');
         document.getElementById('ebkTitle').value = btn.getAttribute('data-title') || '';
         document.getElementById('ebkAuthor').value = btn.getAttribute('data-author') || '';
         document.getElementById('ebkPublisher').value = btn.getAttribute('data-publisher') || '';
         document.getElementById('ebkIsbn').value = btn.getAttribute('data-isbn') || '';
         document.getElementById('ebkTotal').value = btn.getAttribute('data-total') || '1';
         document.getElementById('ebkAvail').value = btn.getAttribute('data-avail') || '1';
         document.getElementById('ebkShelf').value = btn.getAttribute('data-shelf') || '';
         document.getElementById('ebkCourse').value = btn.getAttribute('data-course') || '';
         document.getElementById('ebkDigital').checked = btn.getAttribute('data-digital') === '1';
         document.getElementById('ebkUrl').value = btn.getAttribute('data-url') || '';
      });
   });
});
</script>
@endsection
