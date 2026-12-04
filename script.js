document.querySelectorAll('.alert.success').forEach((el) => {
    setTimeout(() => {
        el.style.opacity = '0';
    }, 4000);
});
