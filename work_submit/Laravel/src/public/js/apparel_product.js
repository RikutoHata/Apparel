const colorButtons = document.querySelectorAll('.color_btn');
const sizeButtons = document.querySelectorAll('.size_btn');

colorButtons.forEach(btn => {
    btn.addEventListener('click', () => {

        
        colorButtons.forEach(b => b.classList.remove('active'));
        btn.classList.add('active');

        const selectedColor = btn.dataset.color;

        sizeButtons.forEach(sizeBtn => {

            const size = sizeBtn.dataset.size;

            const matched = variants.find(v =>
                v.color === selectedColor && v.size === size
            );

            if (!matched || matched.stock <= 0) {
                sizeBtn.disabled = true;
                sizeBtn.classList.add('disabled');
                sizeBtn.innerText = size + " ×";
            } else {
                sizeBtn.disabled = false;
                sizeBtn.classList.remove('disabled');
                sizeBtn.innerText = size;
            }

        });

    });
});