/* global axios, Toast */
'use strict';

document.addEventListener('DOMContentLoaded', function () {
    let currentReturnId = null;

    const acceptModalEl = document.getElementById('acceptModel');
    const rejectModalEl = document.getElementById('rejectModel');

    [acceptModalEl, rejectModalEl].forEach(function (modalEl) {
        if (!modalEl) {
            return;
        }
        modalEl.addEventListener('show.bs.modal', function (event) {
            currentReturnId = event.relatedTarget?.dataset?.id || null;
        });
        modalEl.addEventListener('hidden.bs.modal', function () {
            const noteFields = modalEl.querySelectorAll('textarea');
            noteFields.forEach(function (field) {
                field.value = '';
            });
        });
    });

    function submitDecision(action, comment) {
        if (!currentReturnId) {
            return;
        }
        axios.post('/seller/order-returns/' + currentReturnId + '/decision', {
            action: action,
            seller_comment: comment,
        }).then(function (response) {
            const data = response.data;
            if (data.success === false) {
                Toast.fire({ icon: 'error', title: data.message });
                return;
            }
            Toast.fire({ icon: 'success', title: data.message });
            // Refresh the detail page so the new state (pipeline, decision card, hidden buttons) renders.
            setTimeout(function () { window.location.reload(); }, 1000);
        }).catch(function (error) {
            const msg = error?.response?.data?.message || 'Error';
            Toast.fire({ icon: 'error', title: msg });
        });
    }

    const confirmAccept = document.getElementById('confirmAccept');
    if (confirmAccept) {
        confirmAccept.addEventListener('click', function () {
            const note = document.getElementById('seller_comment')?.value || '';
            submitDecision('approve', note);
        });
    }

    const confirmReject = document.getElementById('confirmReject');
    if (confirmReject) {
        confirmReject.addEventListener('click', function () {
            const note = document.getElementById('seller_comment_reject')?.value || '';
            submitDecision('reject', note);
        });
    }
});
