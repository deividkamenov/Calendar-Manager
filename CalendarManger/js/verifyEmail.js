function addErrorLabel(id, content) {
    var el = document.createElement('label');
    el.id = id;
    el.classList.add('error');
    el.innerHTML = content;
    document.getElementById('msg-verify').appendChild(el);
}

function addSuccessLabel(content) {
    var el = document.createElement('label');
    el.id = 'success';
    el.innerHTML = content;
    document.getElementById('msg-verify').appendChild(el);
}

function verifyEmail() {
	const queryString = window.location.search;
	const urlParams = new URLSearchParams(queryString);
	var data = {
        email: urlParams.get('email'),
        activation_code: urlParams.get('code')
    };
	fetch("./php/Verify.php", {
        method: 'PUT',
        body: JSON.stringify(data)
    }).then(response => response.json())
        .then(r => {
            if (!r['success'])
                addErrorLabel('', `Неуспешна валидация: ${r['msg']}`);
			else
				addSuccessLabel('Успешна валидация на: '+ data.email);
        });
}
