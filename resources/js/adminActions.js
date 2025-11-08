// resources/js/adminActions.js

// --- 1. HELPER FUNCTION ---
function showNotification(message, type = 'success') {
    const box = document.getElementById('adminNotificationBox');
    if (!box) {
        console.error("Notification box #adminNotificationBox not found.");
        return;
    }
    box.style.display = 'block';
    box.innerText = message;
    box.className = `alert alert-${type} mb-4`; 
}

export async function handleAssetDelete(assetId) {
    if (!confirm(`Are you sure you want to delete asset ID: ${assetId}? This cannot be undone.`)) {
        return;
    }
    
    const csrfToken = document.querySelector('meta[name="csrf-token"]').content;

    showNotification(`Deleting asset ${assetId}...`, 'info');

    try {
        const response = await fetch(`/admin/assets/delete/${assetId}`, {
            method: 'DELETE',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrfToken
            }
        });

        const result = await response.json();

        if (response.ok) {
            showNotification(result.message, 'success');
            document.querySelector(`#row-${CSS.escape(assetId)}`)?.remove();
        } else {
            showNotification(result.message || 'Deletion failed due to server error.', 'error');
        }

    } catch (error) {
        showNotification('Network error: Could not reach the server for deletion.', 'error');
    }
}

// --- 5. INITIALIZATION ---

export async function handleUpdate(element) {
    const assetId = element.dataset.assetId;
    const column = element.dataset.column;
    const model = element.dataset.model;
    // For contenteditable, the value is innerText
    const newValue = element.value.trim();
    const oldValue = element.defaultValue; // Requires setting defaultValue on DOMContentLoaded

    if (!assetId || !column || !model || newValue === oldValue) {
        // No change, no action needed
        return;
    }

    const csrfToken = document.querySelector('meta[name="csrf-token"]').content;

    showNotification(`Updating ${column} for asset ${assetId}...`, 'info');

    try {
        const response = await fetch(`/admin/assets/update/${encodeURIComponent(assetId)}`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrfToken,
                'Accept': 'application/json'
            },
            body: JSON.stringify({
                column: column,
                model: model,
                value: newValue
            })
        });

        const result = await response.json();

        if (response.ok && result.success) {
            // Success: Update the element's 'default value' for future comparisons
            element.defaultValue = newValue;
            showNotification(result.message, 'success');
            if (result.message.includes("Asset returned to STOCK") || result.message.includes("Asset assigned to user")) {
                window.location.reload(); 
            }
        } else {
            // Failure: Roll back the display value and show error
            element.innerText = oldValue; 
            showNotification(result.message || 'Update failed due to server error.', 'danger');
        }

    } catch (error) {
        element.innerText = oldValue; // Rollback
        showNotification('Network error: Could not reach the server for update.', 'danger');
    }
}
// At the bottom of adminaction.js
window.handleUpdate = handleUpdate;
document.addEventListener('DOMContentLoaded', function () {
    const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

    // attach click listeners to delete buttons
    document.querySelectorAll('.delete-btn').forEach(btn => {
        btn.addEventListener('click', function () {
            const assetId = this.dataset.id;

            if (!assetId) return;

            if (!confirm(`Are you sure you want to delete asset "${assetId}"? This will also remove linked user/stock records.`)) {
                return;
            }

            // call DELETE endpoint
            fetch(`/admin/assets/delete/${encodeURIComponent(assetId)}`, {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': csrfToken,
                    'Accept': 'application/json',
                    'Content-Type': 'application/json'
                }
            })
            .then(response => {
                if (!response.ok) return response.json().then(j => Promise.reject(j));
                return response.json();
            })
            .then(data => {
                if (data.success) {
                    // remove row from table
                    const row = document.querySelector(`#row-${CSS.escape(assetId)}`);
                    if (row) row.remove();
                    alert(data.message);
                } else {
                    alert('Delete failed: ' + (data.message || 'Unknown error'));
                }
            })
            .catch(err => {
                console.error('Delete error', err);
                alert('An error occurred while deleting. Check console/logs.');
            });
        });
    });
    document.querySelectorAll('input[type="text"], input[type="number"], select').forEach(input => {
    // If the input is disabled, it won't have a value to set, so check for type
        if (input.type !== 'hidden') {
            input.defaultValue = input.value;
        }
    });
    
});




