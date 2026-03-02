@extends('layouts.app')

@section('title', 'Invoice Footer')

@section('content')

<div class="pagetitle">
    <h1>Invoice Footer</h1>
    <nav>
        <ol class="breadcrumb">
            <li class="breadcrumb-item">
                <a href="{{ route('admin.dashboard') }}">Home</a>
            </li>
            <li class="breadcrumb-item">Invoice Footer</li>
            <li class="breadcrumb-item active">Index</li>
        </ol>
    </nav>
</div>

<section class="section">
    <div class="card">
        <div class="card-body">

            <h5 class="card-title">Update Invoice Footer</h5>

            <form id="footerForm">
                @csrf

                <div class="mb-3">
                    <label class="form-label">Header</label>
                    <textarea id="footer_header" class="form-control editor">
{!! $footer->header ?? '' !!}
</textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label">Body</label>
                    <textarea id="footer_body" class="form-control editor">
{!! $footer->body ?? '' !!}
</textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label">Footer</label>
                    <textarea id="footer_footer" class="form-control editor">
{!! $footer->footer ?? '' !!}
</textarea>
                </div>
                
                <div class="mb-3">
    <label class="form-label">Signature of Manager</label>
    <textarea id="signature_manager" class="form-control editor">
{!! $footer->signature_manager ?? '' !!}
</textarea>
</div>

<div class="mb-3">
    <label class="form-label">AC Unit Note</label>
    <textarea id="ac_unit_note" class="form-control editor">
{!! $footer->ac_unit_note ?? '' !!}
</textarea>
</div>

<div class="mb-3">
    <label class="form-label">Signature of Organizer</label>
    <textarea id="signature_organizer" class="form-control editor">
{!! $footer->signature_organizer ?? '' !!}
</textarea>
</div>


                <div class="text-end">
                    <button type="submit" class="btn btn-primary">
                        Update Invoice Footer
                    </button>
                </div>

            </form>

        </div>
    </div>
</section>

<script src="https://cdn.tiny.cloud/1/no-api-key/tinymce/6/tinymce.min.js"></script>

<script>
$(document).ready(function () {

    /* ===== TinyMCE ===== */
    tinymce.init({
        selector: '.editor',
        height: 220,
        menubar: false,
        plugins: 'lists link code',
        toolbar: 'undo redo | bold italic underline | fontsizeselect | alignleft aligncenter alignright | bullist numlist | code',
        branding: false
    });

    /* ===== FORM SUBMIT ===== */
    $('#footerForm').submit(function(e){
        e.preventDefault();

        $.ajax({
            url: "{{ route('admin.invoice-footer.store') }}",
            type: "POST",
            data: {
                _token: '{{ csrf_token() }}',
                header: tinymce.get('footer_header').getContent(),
                body: tinymce.get('footer_body').getContent(),
                footer: tinymce.get('footer_footer').getContent(),
                  signature_manager: tinymce.get('signature_manager').getContent(),
                ac_unit_note: tinymce.get('ac_unit_note').getContent(),
                signature_organizer: tinymce.get('signature_organizer').getContent()
            },
            success: function(res){
                Swal.fire({
                    toast: true,
                    position: 'top-end',
                    icon: 'success',
                    title: res.message,
                    showConfirmButton: false,
                    timer: 3000,
                    timerProgressBar: true
                });
            },
            error: function(){
                Swal.fire({
                    toast: true,
                    position: 'top-end',
                    icon: 'error',
                    title: 'Something went wrong!',
                    showConfirmButton: false,
                    timer: 3000
                });
            }
        });
    });

});
</script>

@endsection
