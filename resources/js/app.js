import './bootstrap';
// resources/js/app.js
import { createIcons, icons } from 'lucide';
import Swal from 'sweetalert2';

// Reference the edit user form
const editUserForm = document.getElementById('edit-user-form');

// Run on initial load
document.addEventListener("DOMContentLoaded", () => {
    createIcons({ icons });

    // Update icons for dynamically added elements
    document.addEventListener('click', (event) => {
        if (event.target.closest('.edit-user-button')) {
            createIcons({ icons });
        }
    });
});

// Run again after Livewire DOM updates
document.addEventListener("livewire:update", () => {
    createIcons({ icons });
});

// (Livewire v3 also supports "livewire:navigated")
document.addEventListener("livewire:navigated", () => {
    createIcons({ icons });
});

window.Swal = Swal;