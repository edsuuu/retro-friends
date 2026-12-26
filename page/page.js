const page = document.documentElement;
const calm = matchMedia('(prefers-reduced-motion: reduce)');

page.classList.add('js');

// Cada estado bate uma vez ao entrar.
const scenes = [...document.querySelectorAll('.scene')];
const watcher = new IntersectionObserver((entries) => {
    for (const { target, isIntersecting } of entries) {
        if (! isIntersecting) {
            continue;
        }

        watcher.unobserve(target);
        (target.closest('.scene') ?? target).classList.add('in');
    }
}, { rootMargin: '0px 0px -15% 0px' });

document.querySelectorAll('.scene h3, .mosaic').forEach((element) => watcher.observe(element));

// O carimbo do estado anterior só é riscado quando o seguinte passa do meio da tela.
const striker = new IntersectionObserver((entries) => {
    for (const { target, isIntersecting } of entries) {
        if (isIntersecting) {
            striker.unobserve(target);
            scenes.slice(0, scenes.indexOf(target.closest('.scene'))).forEach((earlier) => earlier.classList.add('in', 'past'));
        }
    }
}, { rootMargin: '0px 0px -50% 0px' });

document.querySelectorAll('.scene h3').forEach((element) => striker.observe(element));

// Os outros onze modelos só baixam quando alguém chega perto da escolha.
const hero = document.querySelector('.hero');
const loadModels = () => hero.querySelectorAll('img[loading="lazy"]').forEach((image) => { image.loading = 'eager'; });

for (const type of ['pointerover', 'focusin']) {
    hero.addEventListener(type, loadModels, { once: true });
}

// Mesma conta de CoupleSitePublicationService: pagamento + dias do plano.
const form = document.querySelector('.until');
const stamp = form.querySelector('.date-stamp');

const showDate = () => {
    const days = new FormData(form).get('plan');
    const until = new Date();
    until.setDate(until.getDate() + Number(days));

    stamp.querySelector('.date-label').textContent = days ? 'Pago hoje, sairia do ar em' : 'Pago hoje,';
    stamp.querySelector('strong').textContent = days ? until.toLocaleDateString('pt-BR') : 'não tem data para sair';
};

form.addEventListener('change', () => {
    showDate();

    if (! calm.matches) {
        stamp.animate([{ scale: 1.15 }, { scale: 1 }], { duration: 120, easing: 'cubic-bezier(0.2, 0.7, 0.2, 1)' });
    }
});

showDate();
form.hidden = false;
