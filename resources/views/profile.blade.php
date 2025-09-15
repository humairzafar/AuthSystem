@extends('layout.app')
@section('title', 'My Profile')

@section('content')
<div class="container-fluid profile-header p-0 m-0 bg-white">
    <div class="row">
        <div class="col-md-12 mb-4">
            <div class="profile-card"></div>
        </div>

        <!-- Profile Image -->
        <div class="col-md-3 text-center">
            <img id="profile-avatar"
                 src="{{ asset('storage/' . $users->image_url) }}"
                 alt="Profile Picture"
                 class="rounded-circle"
                 width="120">
        </div>

        <!-- Profile Details -->
        <div class="col-md-9">
            <!-- Details section -->
            <div id="profile-details" class="profile-details p-4">
                <h2>Name: <span id="display-name">{{ $users->name }}</span></h2>
                <h2>Email: <span id="display-email">{{ $users->email }}</span></h2>
                <h2>Number: <span id="display-number">{{ $users->number }}</span></h2>
                <h2>DOB: <span id="display-dob">{{ $users->dob }}</span></h2>

                <button class="btn btn-primary mt-3" id="edit-btn">Edit Profile</button>
            </div>

            <!-- Edit form (hidden initially) -->
            <div id="profile-form" style="display:none;" class="profile-details p-4">
                <h3 class="mb-4">Edit Profile</h3>
                <form id="updateProfileForm" enctype="multipart/form-data">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Name</label>
                        <input type="text" name="name" class="form-control" value="{{ $users->name }}">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" class="form-control" value="{{ $users->email }}" readonly>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Number</label>
                        <input type="text" name="number" class="form-control" value="{{ $users->number }}">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">DOB</label>
                        <input type="date" name="dob" class="form-control" value="{{ $users->dob }}">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Profile Image</label>
                        <input type="file" name="image_url" class="form-control" accept="image/*">
                    </div>
                    <button type="submit" class="btn btn-success">Update</button>
                    <button type="button" class="btn btn-secondary" id="cancel-btn">Cancel</button>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- jQuery -->
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<!-- Toastr JS -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
<!-- Bootstrap JS Bundle -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<script>
$(document).ready(function () {
    // Edit button click handler
    $("#edit-btn").click(function () {
        $("#profile-details").hide();
        $("#profile-form").show();
    });

    // Cancel edit button click handler
    $("#cancel-btn").click(function () {
        $("#profile-form").hide();
        $("#profile-details").show();
    });

    // Handle form submit via AJAX
    $("#updateProfileForm").submit(function (e) {
        e.preventDefault();

        let formData = new FormData(this);

        $.ajax({
            url: "{{ route('profile.update') }}", // make sure route exists
            type: "POST",
            data: formData,
            contentType: false,
            processData: false,
            success: function (response) {
                if (response.status === 'success') {
                    // Update UI
                    $("#display-name").text(response.user.name);
                    $("#display-email").text(response.user.email);
                    $("#display-number").text(response.user.number);
                    $("#display-dob").text(response.user.dob);

                    if (response.user.image_url) {
                        $("#profile-avatar").attr("src", "{{ asset('') }}" + response.user.image_url);
                    }

                    // Toggle views
                    $("#profile-form").hide();
                    $("#profile-details").show();

                    // Toastr success
                    toastr.success(response.message);
                }
            },
            error: function (xhr) {
                if (xhr.responseJSON && xhr.responseJSON.errors) {
                    $.each(xhr.responseJSON.errors, function (key, value) {
                        toastr.error(value[0]);
                    });
                } else {
                    toastr.error("Something went wrong. Please try again.");
                }
            }
        });
    });
});
</script>
@endsection
