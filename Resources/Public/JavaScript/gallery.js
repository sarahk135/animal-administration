document.addEventListener('DOMContentLoaded', function () {

  const mainImage = document.getElementById('mainImage');
  const thumbs = document.querySelectorAll('.animal-gallery__thumbs img');
  const gallery = document.getElementById('animal-gallery__main');
  thumbs.forEach(thumb => {

    thumb.addEventListener('click', function () {
      mainImage.classList.add('fade');
      const newSrc = this.dataset.full;
      gallery.style.backgroundImage = `url('${newSrc}')`;
      gallery.style.backgroundSize = 'cover';
      gallery.style.backgroundPosition = 'center';
      setTimeout(() => {
        mainImage.src = newSrc;
        mainImage.classList.remove('fade');
      }, 300);

    });
  });

});
