import './styles/app.css';
import 'bootstrap';
import 'bootstrap/dist/css/bootstrap.min.css';
import 'bootstrap-icons/font/bootstrap-icons.css';


document.addEventListener('show.bs.modal', (event) => {
    if (event.target.id !== 'galleryModal') {
        return;
    }

    const index = Number(event.relatedTarget?.dataset.slide ?? 0);
    const items = event.target.querySelectorAll('.carousel-item');

    items.forEach((item, i) => item.classList.toggle('active', i === index));
});