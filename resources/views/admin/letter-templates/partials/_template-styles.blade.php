{{-- FILE: resources/views/admin/letter-templates/partials/_template-styles.blade.php --}}

<style>
/* Template Library Styles */
.bg-gradient-info {
    background: linear-gradient(135deg, #17a2b8 0%, #138496 100%);
}

.cursor-pointer {
    cursor: pointer;
}

.hover-template {
    transition: all 0.3s ease;
    border: 2px solid #e9ecef !important;
}

.hover-template:hover {
    transform: translateY(-8px);
    box-shadow: 0 12px 24px rgba(0,0,0,0.15) !important;
    border-color: #0d6efd !important;
}

/* Responsive */
@media (max-width: 768px) {
    .btn-lg {
        font-size: 0.9rem;
        padding: 0.5rem 1rem;
    }
}
</style>