 const API_URL = '../admin/get_elibrary.php';
// const API_URL = '/Mergeeeeeeee/Merge%20copy/admin/get_elibrary.php';

let data = [];
let currentCat        = 'all';
let currentSearch     = '';
let activeItem        = null;
let currentTypeFilter = 'all';

const catIcons = {
    webdev:    'fa-code',
    graphics:  'fa-pen-nib',
    marketing: 'fa-bullhorn',
    ai:        'fa-brain',
    data:      'fa-chart-bar',
    book:      'fa-book-open',
    research:  'fa-file-lines'
};

async function loadData() {
    const container = document.getElementById('lib');
    container.innerHTML = `<div class="th-empty-state"><i class="fas fa-spinner fa-spin"></i><p>Loading...</p></div>`;
    try {
        const res  = await fetch(API_URL);
        const json = await res.json();
        data = json;
        updateCounts();
        draw(getFiltered());
    } catch (err) {
        container.innerHTML = `<div class="th-empty-state"><i class="fas fa-exclamation-triangle"></i><p>Data didn’t load. Please refresh.</p></div>`;
    }
}

function updateCounts() {
    const cats = ['webdev','graphics','marketing','ai','data'];
    document.getElementById('cnt-all').textContent = data.length;
    cats.forEach(c => {
        document.getElementById('cnt-' + c).textContent = data.filter(d => d.category === c).length;
    });
}

function getFiltered() {
    let items = data;
    if (currentTypeFilter !== 'all') items = items.filter(d => d.type === currentTypeFilter);
    if (currentCat !== 'all')        items = items.filter(d => d.category === currentCat);
    if (currentSearch) {
        const val = currentSearch.toLowerCase();
        items = items.filter(d =>
            d.title.toLowerCase().includes(val) || d.author.toLowerCase().includes(val)
        );
    }
    return items;
}

function openModal(item) {
    activeItem = item;
    const icon = catIcons[item.category] || (item.type === 'book' ? 'fa-book-open' : 'fa-file-lines');
    document.getElementById('modal-icon').innerHTML    = `<i class="fas ${icon}"></i>`;
    document.getElementById('modal-title').textContent   = item.title;
    document.getElementById('modal-author').textContent  = item.author;
    document.getElementById('modal-type').textContent    = item.type.charAt(0).toUpperCase() + item.type.slice(1);
    document.getElementById('modal-date').textContent    = item.date;
    document.getElementById('modal-link-input').value    = item.link || '';
    document.getElementById('modal').classList.add('th-open');
    document.body.style.overflow = 'hidden';
}

function closeModal() {
    document.getElementById('modal').classList.remove('th-open');
    document.body.style.overflow = '';
    activeItem = null;
}

function closeModalOutside(e) {
    if (e.target === document.getElementById('modal')) closeModal();
}

function openResource() {
    const linkInput = document.getElementById('modal-link-input').value.trim();
    if (!linkInput || linkInput === '#') {
        alert('Koi link available nahi hai. Admin se contact karein.');
        return;
    }
    let url = linkInput;
    if (!url.startsWith('http://') && !url.startsWith('https://')) url = 'https://' + url;
    window.open(url, '_blank');
}

document.addEventListener('keydown', e => { if (e.key === 'Escape') closeModal(); });

function draw(items) {
    const container = document.getElementById('lib');
    container.innerHTML = '';
    if (items.length === 0) {
        container.innerHTML = `<div class="th-empty-state"><i class="fas fa-search"></i><p>No resources found</p></div>`;
        return;
    }
    items.forEach((item, idx) => {
        const icon       = catIcons[item.category] || (item.type === 'book' ? 'fa-book-open' : 'fa-file-lines');
        const badgeLabel = item.type.charAt(0).toUpperCase() + item.type.slice(1);
        const div        = document.createElement('div');
        div.className    = 'th-list-item';
        div.style.animationDelay = `${idx * 0.05}s`;
        const iconHtml = item.cover_image
            ? `<img src="../../admin/${item.cover_image}" class="th-item-icon" style="width:48px;height:48px;object-fit:cover;border-radius:8px;" alt="cover">`
            : `<div class="th-item-icon"><i class="fas ${icon}"></i></div>`;
        div.innerHTML = `
            <div class="th-item-info">
                ${iconHtml}
                <div class="th-item-details">
                    <h3>${item.title}</h3>
                    <p>By ${item.author}</p>
                </div>
            </div>
            <div class="th-item-tag"><span class="th-badge th-${item.category}">${badgeLabel}</span></div>
            <div class="th-item-date">${item.date}</div>
            <div class="th-item-action"><div class="th-btn-round"><i class="fas fa-arrow-right"></i></div></div>
        `;
        div.addEventListener('click', () => openModal(item));
        container.appendChild(div);
    });
}

function setCat(cat) {
    currentCat    = cat;
    currentSearch = '';
    document.getElementById('find').value = '';
    document.querySelectorAll('.th-cat-btn').forEach(btn => {
        btn.classList.toggle('th-active', btn.dataset.cat === cat);
    });
    draw(getFiltered());
}

function search() {
    currentSearch = document.getElementById('find').value;
    draw(getFiltered());
}

function filterSidebar(filter) {
    document.querySelectorAll('.th-nav-item[data-filter]').forEach(i => i.classList.remove('th-active'));
    document.querySelector(`[data-filter="${filter}"]`).classList.add('th-active');
    currentSearch = '';
    document.getElementById('find').value = '';
    currentCat = 'all';
    document.querySelectorAll('.th-cat-btn').forEach(btn => {
        btn.classList.toggle('th-active', btn.dataset.cat === 'all');
    });
    if      (filter === 'all')      currentTypeFilter = 'all';
    else if (filter === 'books')    currentTypeFilter = 'book';
    else if (filter === 'research') currentTypeFilter = 'research';
    draw(getFiltered());
}

document.querySelectorAll('.th-cat-btn').forEach(btn => {
    btn.addEventListener('click', () => setCat(btn.dataset.cat));
});
document.querySelectorAll('.th-nav-item[data-filter]').forEach(item => {
    item.addEventListener('click', () => filterSidebar(item.dataset.filter));
});

loadData();