// 📝 Validação do formulário
function validarFormulario() {
    let nome = document.querySelector("input[name='nome']").value.trim();
    let email = document.querySelector("input[name='email']").value.trim();

    if (nome.length < 3) {
        alert("Nome deve ter pelo menos 3 caracteres.");
        return false;
    }
    // Validação de email mais completa
    const regexEmail = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    if (!regexEmail.test(email)) {
        alert("Email inválido.");
        return false;
    }
    return true;
}

// 🌙 Alternância de tema (dark mode)
const body = document.body;
const toggleBtn = document.getElementById("toggleTema");

if (toggleBtn) {
    // 🔄 Carregar preferência salva
    if (localStorage.getItem("tema") === "escuro") {
        body.classList.add("dark-mode");
        toggleBtn.textContent = "Modo Claro";
        toggleBtn.classList.remove("btn-light");
        toggleBtn.classList.add("btn-dark");
    } else {
        toggleBtn.textContent = "Modo Escuro";
        toggleBtn.classList.remove("btn-dark");
        toggleBtn.classList.add("btn-light");
    }

    // 🎛 Alternar tema e salvar preferência
    toggleBtn.addEventListener("click", function() {
        body.classList.toggle("dark-mode");
        if (body.classList.contains("dark-mode")) {
            localStorage.setItem("tema", "escuro");
            this.textContent = "Modo Claro";
            this.classList.remove("btn-light");
            this.classList.add("btn-dark");
        } else {
            localStorage.setItem("tema", "claro");
            this.textContent = "Modo Escuro";
            this.classList.remove("btn-dark");
            this.classList.add("btn-light");
        }
    });
}

