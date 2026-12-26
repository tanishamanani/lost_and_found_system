document.addEventListener('DOMContentLoaded', () => {
    const clickableImage = document.getElementById('clickable-image');
    const imageMenu = document.getElementById('image-menu');

    // Toggle the menu's visibility on image click
    clickableImage.addEventListener('click', (event) => {
        event.stopPropagation(); // Prevent the body click listener from firing
        imageMenu.style.display = imageMenu.style.display === 'block' ? 'none' : 'block';
    });

    // Hide the menu if the user clicks anywhere else on the page
    document.addEventListener('click', (event) => {
        if (!imageMenu.contains(event.target) && event.target !== clickableImage) {
            imageMenu.style.display = 'none';
        }
    });
});