function check_period_btns() {
   const btn_add_reward = document.getElementById('show-add-period');
   if (btn_add_reward) {
      btn_add_reward.onclick = null;
      btn_add_reward.addEventListener('click', function handler() {
         fetch('/battlepass/view/inc/add_period.inc')
            .then(response => response.text())
            .then(html => {
               document.getElementById('add-period').innerHTML = html;
            });
         btn_add_reward.removeEventListener('click', handler);
      });
   }
}

document.addEventListener('DOMContentLoaded', function () {
    const stateConfigs = [
        { param: 'added_period',   message: 'Период успешно добавлен' },
        { param: 'edited_period',  message: 'Период успешно обновлен' },
        { param: 'deleted_period', message: 'Период успешно удален' }
    ];
    const params = new URLSearchParams(window.location.search);
    //Найдём активный параметр
    const found = stateConfigs.find(x => params.get(x.param) === '1');
    if (!found) return;

    //Для динамических элементов лучше ждать их появления...
    function tryClickNavItem(retries = 10) {
        const nav = Array.from(document.querySelectorAll('.nav_item'))
            .find(el => el.textContent.trim() === 'Настройка периода');
        if (nav) {
            nav.click();
            showSuccessMsg(found.message);
        } else if (retries > 0) {
            setTimeout(() => tryClickNavItem(retries - 1), 200);
        } else {
            //Элемент не найден
            showSuccessMsg('Элемент "Настройка периода" не найден!');
        }
    }

    function showSuccessMsg(msg) {
        const div = document.createElement('div');
        div.textContent = msg;
        div.style.position = 'fixed';
        div.style.top = '20px';
        div.style.right = '20px';
        div.style.padding = '15px 25px';
        div.style.background = '#4caf50';
        div.style.color = '#fff';
        div.style.borderRadius = '7px';
        div.style.fontSize = '18px';
        div.style.zIndex = 9999;
        div.style.boxShadow = "0 2px 10px rgba(0,0,0,0.15)";
        document.body.appendChild(div);
        setTimeout(() => div.remove(), 4000);
    }

    tryClickNavItem();
});
