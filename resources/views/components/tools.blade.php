<div class="col-12 col-md-4 mb-4">
    <div class="text-box d-inline-block w-100 px-4 py-3 rounded-3 shadow-sm text-center hover-box">
        <h4 class="mb-0 fw-semibold text-dark">{{ $tool->name }}</h4>
    </div>
</div>

<style>
    .text-box {
        background: #ffffff;
        border: 1px solid #e0e0e0;
        transition: all 0.3s ease-in-out;
    }

    .hover-box:hover {
        background: linear-gradient(135deg, #007bff, #00c6ff);
        color: #fff !important;
        transform: translateY(-5px);
        box-shadow: 0 8px 20px rgba(0, 123, 255, 0.3);
    }

    .hover-box:hover h4 {
        color: #fff !important;
    }
</style>
