const thumbnails = document.querySelectorAll('.thumbnail');
const currentPhoto = document.getElementById('current-photo');
thumbnails.forEach(thumbnail => {
    thumbnail.addEventListener('click', () => {
        let photo=currentPhoto.src;
        currentPhoto.src = thumbnail.src;
        currentPhoto.style.width='auto'
        currentPhoto.style.height='500px';
        thumbnail.src=photo;
        thumbnails.forEach(thumb => thumb.style.border = '2px solid transparent');
        thumbnail.style.border = '2px solid #F96E2A';
    });
});
