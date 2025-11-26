function check_reward_btns() {
   const btn_add_reward = document.getElementById('show-add-reward');
   if (btn_add_reward) {
      btn_add_reward.onclick = null;
      btn_add_reward.addEventListener('click', function handler() {
         fetch('/battlepass/view/inc/add_reward.inc')
            .then(response => response.text())
            .then(html => {
               document.getElementById('add-reward').innerHTML = html;
            });
         btn_add_reward.removeEventListener('click', handler);
      });
   }
}

document.addEventListener('DOMContentLoaded', function () {
    const params = new URLSearchParams(window.location.search);

    //Список всех возможных событий + сообщение для success-popup
    const actions = [
        { param: 'add_reward', msg: 'Награда успешно добавлена' },
        { param: 'edited_reward', msg: 'Награда успешно обновлена' },
        { param: 'deleted_reward', msg: 'Награда успешно удалена' },
        { param: 'edited_level', msg: 'Уровень успешно обновлен' }
    ];

    //Ищем какой параметр из трёх стоит в URL
    const found = actions.find(x => params.get(x.param) === '1');
    if (!found) return;

    //1. Кликаем по "Награды за уровни"
    const navTasks = Array.from(document.querySelectorAll('.nav_item')).find(
        el => el.textContent.trim() === 'Награды за уровни'
    );
    if (navTasks) navTasks.click();

    //2. Ждём появления кнопки "Все"
    let attempts = 0;
    const maxAttempts = 20;
    const interval = setInterval(function () {
        const params = new URLSearchParams(window.location.search);
        const get_category = params.get('category') || 'lvl';
        const allBtn = Array.from(document.querySelectorAll('#submenu .nav_item')).find(
            el => el.getAttribute('onclick') &&
                  el.getAttribute('onclick').includes('category='+get_category)
        );

        if (allBtn) {
            allBtn.click();
            clearInterval(interval);

            //3. Показываем сообщение после еще 300мс
            setTimeout(function () {
                showSuccessMsg(found.msg);
            }, 300);
        } else if (++attempts > maxAttempts) {
            clearInterval(interval);
            //Можно вывести ошибку если не нашли нужную кнопку
        }
    }, 200);

    //Сообщение об успехе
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
});
