/**
 * Infinite Loop Slider
 * Smooth carousel for nail images with seamless looping
 */

export function initInfiniteSlider(containerId, options = {}) {
  const {
    autoPlay = true,
    interval = 3000,
    speed = 600,
    visibleItems = 3,
    gap = 20,
  } = options;

  const container = document.getElementById(containerId);
  if (!container) return;

  const track = container.querySelector('.slider-track');
  const items = Array.from(track.querySelectorAll('.slider-item'));
  const dotsContainer = container.querySelector('.slider-dots');

  let currentIndex = 0;
  let autoPlayInterval;
  let isTransitioning = false;

  // Clone items for infinite loop effect
  const clonedItems = items.map(item => item.cloneNode(true));
  clonedItems.forEach(item => track.appendChild(item));

  // Create dots for navigation
  function createDots() {
    if (!dotsContainer) return;
    items.forEach((_, index) => {
      const dot = document.createElement('button');
      dot.className = `slider-dot ${index === 0 ? 'active' : ''}`;
      dot.setAttribute('data-index', index);
      dot.addEventListener('click', () => goToSlide(index));
      dotsContainer.appendChild(dot);
    });
  }

  // Update dots
  function updateDots(index) {
    if (!dotsContainer) return;
    const dots = dotsContainer.querySelectorAll('.slider-dot');
    dots.forEach(dot => dot.classList.remove('active'));
    dots[index % items.length]?.classList.add('active');
  }

  // Calculate scroll position
  function getScrollPosition(index) {
    const itemWidth = items[0]?.offsetWidth || 0;
    return index * (itemWidth + gap);
  }

  // Move to specific slide
  function goToSlide(index, smooth = true) {
    if (isTransitioning && currentIndex !== index) return;

    currentIndex = index;
    const position = -getScrollPosition(index);

    track.style.transition = smooth ? `transform ${speed}ms cubic-bezier(0.25, 0.46, 0.45, 0.94)` : 'none';
    track.style.transform = `translateX(${position}px)`;

    updateDots(index);

    if (smooth) {
      isTransitioning = true;
      setTimeout(() => {
        isTransitioning = false;
        // Reset to original if at cloned section
        if (index >= items.length) {
          track.style.transition = 'none';
          currentIndex = index % items.length;
          track.style.transform = `translateX(${-getScrollPosition(currentIndex)}px)`;
        }
      }, speed);
    }
  }

  // Next slide
  function nextSlide() {
    const nextIndex = (currentIndex + 1) % items.length;
    goToSlide(currentIndex + 1);

    // Reset to beginning seamlessly if needed
    if (currentIndex + 1 >= items.length) {
      setTimeout(() => {
        track.style.transition = 'none';
        currentIndex = 0;
        track.style.transform = `translateX(0)`;
      }, speed);
    }
  }

  // Previous slide
  function prevSlide() {
    if (currentIndex === 0) {
      track.style.transition = 'none';
      currentIndex = items.length;
      track.style.transform = `translateX(${-getScrollPosition(currentIndex)}px)`;

      setTimeout(() => {
        track.style.transition = `transform ${speed}ms cubic-bezier(0.25, 0.46, 0.45, 0.94)`;
        currentIndex--;
        track.style.transform = `translateX(${-getScrollPosition(currentIndex)}px)`;
      }, 50);
    } else {
      currentIndex--;
      track.style.transition = `transform ${speed}ms cubic-bezier(0.25, 0.46, 0.45, 0.94)`;
      track.style.transform = `translateX(${-getScrollPosition(currentIndex)}px)`;
    }
    updateDots(currentIndex);
  }

  // Auto play
  function startAutoPlay() {
    if (!autoPlay) return;
    autoPlayInterval = setInterval(nextSlide, interval);
  }

  function stopAutoPlay() {
    clearInterval(autoPlayInterval);
  }

  // Event listeners
  const prevBtn = container.querySelector('.slider-prev');
  const nextBtn = container.querySelector('.slider-next');

  if (prevBtn) prevBtn.addEventListener('click', prevSlide);
  if (nextBtn) nextBtn.addEventListener('click', nextSlide);

  container.addEventListener('mouseenter', stopAutoPlay);
  container.addEventListener('mouseleave', startAutoPlay);

  // Keyboard navigation
  document.addEventListener('keydown', (e) => {
    if (e.key === 'ArrowLeft') prevSlide();
    if (e.key === 'ArrowRight') nextSlide();
  });

  // Initialize
  createDots();
  startAutoPlay();

  // Return controls for external use
  return {
    next: nextSlide,
    prev: prevSlide,
    goTo: goToSlide,
    play: startAutoPlay,
    stop: stopAutoPlay,
  };
}

// Auto-initialize on page load
document.addEventListener('DOMContentLoaded', () => {
  const slider = document.getElementById('nailSlider');
  if (slider) {
    initInfiniteSlider('nailSlider', {
      autoPlay: true,
      interval: 4000,
      speed: 700,
      visibleItems: 3,
      gap: 20,
    });
  }
});
