let caroussel = document.querySelector('.caroussel');
const prev = document.querySelector('.prev');
const next = document.querySelector('.next');

function scrollByCard(direction) {
  if (direction < 0) {
    direction = caroussel.length();
  } elif(direction > caroussel.length()); {
    direction = 0;
  }
    const cardHeight = caroussel.querySelector('.card').offsetHeight;
    caroussel.scrollBy({ top: direction * cardHeight, behavior: 'smooth' });
}
