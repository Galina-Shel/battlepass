function check_task_btns() {
   const btn_add_task = document.getElementById('show-add-task');
   if (btn_add_task) {
      btn_add_task.onclick = null;
      btn_add_task.addEventListener('click', function handler() {
         fetch('/battlepass/view/inc/add_task.inc')
            .then(response => response.text())
            .then(html => {
               document.getElementById('add-task').innerHTML = html;
            });
         btn_add_task.removeEventListener('click', handler);
      });
   }
}

document.addEventListener('DOMContentLoaded', function () {
    const stateConfigs = [
        { param: 'added',   message: 'Задание успешно добавлено' },
        { param: 'edited',  message: 'Задание успешно обновлено' },
        { param: 'deleted', message: 'Задание успешно удалено' }
    ];

    const params = new URLSearchParams(window.location.search);

    //Универсальная функция обработки состояния
    function handleState(paramName, successMsg) {
        if (params.get(paramName) === '1') {
            //1. Имитировать клик по "Задания"
            const navTasks = Array.from(document.querySelectorAll('.nav_item')).find(
                el => el.textContent.trim() === 'Задания'
            );
            if (navTasks) navTasks.click();

            //2. Ждем появления submenu - max attempts на случай долгой загрузки
            let attempts = 0;
            const maxAttempts = 20;
            const interval = setInterval(function () {
                //Повторно читаем параметры в случае изменения в адресной строке
                const currentParams = new URLSearchParams(window.location.search);
                const get_category = currentParams.get('category') || 'all';
                //ищем <a> с нужным onclick!
                const allBtn = Array.from(document.querySelectorAll('#submenu .nav_item')).find(
                    el => el.getAttribute('onclick') &&
                        el.getAttribute('onclick').includes('category='+get_category)
                );

                if (allBtn) {
                    allBtn.click();
                    clearInterval(interval);

                    //3. Показываем сообщение после еще 300мс (или после загрузки контента)
                    setTimeout(function () {
                        showSuccessMsg(successMsg);
                    }, 300);
                } else if (++attempts > maxAttempts) {
                    clearInterval(interval);
                    //Можно вывести ошибку, если нужно
                }
            }, 200);
        }
    }

    //Показывает всплывающее сообщение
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
        setTimeout(() => div.remove(), 4000); //Убрать через 4 секунды
    }

    //Проверяем и обрабатываем каждое возможное состояние
    stateConfigs.forEach(cfg => handleState(cfg.param, cfg.message));
});
