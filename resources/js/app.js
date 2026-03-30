import './bootstrap';
import * as bootstrap from 'bootstrap';
import DataTable from 'datatables.net-bs5';

window.bootstrap = bootstrap;
window.DataTable = DataTable;

document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('[data-datatable]').forEach((table) => {
        if (table.dataset.datatableInitialized === 'true') {
            return;
        }

        new DataTable(table, {
            pageLength: 5,
            lengthMenu: [5, 10, 25, 50],
            order: [],
            columnDefs: [
                {
                    targets: -1,
                    orderable: false,
                    searchable: false,
                },
            ],
            language: {
                search: '',
                searchPlaceholder: 'Search files...',
            },
        });

        table.dataset.datatableInitialized = 'true';
    });

    const deleteConfirmModalElement = document.getElementById('deleteConfirmModal');
    const deleteConfirmModalButton = document.getElementById('deleteConfirmModalButton');
    const deleteConfirmModalItem = document.getElementById('deleteConfirmModalItem');

    if (deleteConfirmModalElement && deleteConfirmModalButton && deleteConfirmModalItem) {
        const deleteConfirmModal = new bootstrap.Modal(deleteConfirmModalElement);
        let pendingDeleteForm = null;

        document.querySelectorAll('form[data-confirm-delete]').forEach((form) => {
            form.addEventListener('submit', (event) => {
                event.preventDefault();

                pendingDeleteForm = form;
                deleteConfirmModalItem.textContent = form.dataset.itemName || 'This file record';
                deleteConfirmModal.show();
            });
        });

        deleteConfirmModalButton.addEventListener('click', () => {
            if (!pendingDeleteForm) {
                return;
            }

            pendingDeleteForm.submit();
        });

        deleteConfirmModalElement.addEventListener('hidden.bs.modal', () => {
            pendingDeleteForm = null;
            deleteConfirmModalItem.textContent = 'This file record';
        });
    }
});
