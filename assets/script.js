
document.addEventListener('DOMContentLoaded', () => {
  const scrollCards = document.querySelectorAll('.scroll-card');

  const revealOnScroll = () => {
    const triggerBottom = window.innerHeight * 0.85;
    scrollCards.forEach(card => {
      const cardTop = card.getBoundingClientRect().top;
      if (cardTop < triggerBottom) {
        card.classList.add('animate');
      }
    });
  };

  window.addEventListener('scroll', revealOnScroll);
  window.addEventListener('load', revealOnScroll);
  
});

