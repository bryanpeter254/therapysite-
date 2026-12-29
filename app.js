// Ask before booking, cancelling or deleting
document.querySelectorAll('form[data-confirm]').forEach(form => {
  form.addEventListener('submit', e => {
    if (form.dataset.confirm && !confirm(form.dataset.confirm)) e.preventDefault();
  });
});

const carousel = document.getElementById('carousel');
if (carousel) {
  const search = document.getElementById('search'), category = document.getElementById('category');
  const filter = () => carousel.querySelectorAll('.item').forEach(card => {
    card.hidden = !card.dataset.text.toLowerCase().includes(search.value.toLowerCase()) ||
      (category.value && card.dataset.cat !== category.value);
  });
  search.addEventListener('input', filter);
  category.addEventListener('change', filter);
  document.querySelectorAll('[data-slide]').forEach(b =>
    b.addEventListener('click', () => carousel.scrollBy({ left: 300 * b.dataset.slide, behavior: 'smooth' })));
  document.getElementById('quizform').addEventListener('submit', e => {
    e.preventDefault();
    const score = [...new FormData(e.target).values()].reduce((sum, v) => sum + Number(v), 0);
    const result = document.getElementById('result');
    result.querySelector('p').textContent = score >= 7 ? 'Several of these patterns come up often for you. Talking them through could help.'
      : score >= 4 ? 'Some of these feel familiar. A free call is a gentle place to explore them.'
      : 'These come up less for you. You are still welcome to talk about anything on your mind.';
    result.hidden = false;
  });
}
