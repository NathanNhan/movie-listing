
document.addEventListener('DOMContentLoaded', function () {
    var textarea = document.getElementById('ml_detail');
    if (textarea) {
        textarea.focus();
        textarea.setSelectionRange(0, 0);
    }
});
