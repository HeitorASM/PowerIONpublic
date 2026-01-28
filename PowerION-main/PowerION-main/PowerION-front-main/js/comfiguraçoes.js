document.addEventListener("DOMContentLoaded", function () {
  // Carregar dados do usuário do servidor
  loadUserData();

  const userSettingsForm = document.getElementById("userSettingsForm");
  if (userSettingsForm) {
    userSettingsForm.addEventListener("submit", function (e) {
      e.preventDefault();
      saveUserData();
    });
  }

  const cancelBtn = document.getElementById("cancelBtn");
  if (cancelBtn) {
    cancelBtn.addEventListener("click", function () {
      loadUserData();
      showAlert("Alterações canceladas.", "info");
    });
  }

  const deleteDataBtn = document.getElementById("deleteDataBtn");
  if (deleteDataBtn) {
    deleteDataBtn.addEventListener("click", function () {
      if (
        confirm(
          "Tem certeza que deseja apagar todos os seus dados? Esta ação não pode ser desfeita."
        )
      ) {
        deleteAccount();
      }
    });
  }

  const logoutBtn = document.getElementById("logoutBtn");
  if (logoutBtn) {
    logoutBtn.addEventListener("click", function () {
      if (confirm("Tem certeza que deseja sair da sua conta?")) {
        window.location.href = "php/logout.php";
      }
    });
  }

  const passwordForm = document.getElementById("passwordForm");
  if (passwordForm) {
    passwordForm.addEventListener("submit", function (e) {
      e.preventDefault();
      changePassword();
    });
  }

  async function loadUserData() {
    try {
      // Os dados já são carregados pelo PHP diretamente no HTML
      // Esta função mantém a compatibilidade com o código existente
      const userData = {
        name: document.getElementById("name").value,
        email: document.getElementById("email").value,
        phone: document.getElementById("phone").value,
        location: document.getElementById("location").value,
      };

      localStorage.setItem("userData", JSON.stringify(userData));
    } catch (error) {
      console.error("Erro ao carregar dados:", error);
    }
  }

  async function saveUserData() {
    const formData = new FormData(document.getElementById('userSettingsForm'));
    
    try {
      const response = await fetch('php/atualizar_perfil.php', {
        method: 'POST',
        body: formData
      });
      
      const result = await response.json();
      
      if (result.success) {
        showAlert("Informações salvas com sucesso!", "success");
      } else {
        showAlert(result.message, "danger");
      }
    } catch (error) {
      console.error("Erro ao salvar dados:", error);
      showAlert("Erro ao conectar com o servidor", "danger");
    }
  }

  async function changePassword() {
    const currentPassword = document.getElementById("currentPassword").value;
    const newPassword = document.getElementById("newPassword").value;
    const confirmPassword = document.getElementById("confirmPassword").value;

    if (newPassword !== confirmPassword) {
      showAlert("As senhas não coincidem!", "danger");
      return;
    }

    if (newPassword.length < 6) {
      showAlert("A senha deve ter pelo menos 6 caracteres!", "danger");
      return;
    }

    const formData = new FormData();
    formData.append('currentPassword', currentPassword);
    formData.append('newPassword', newPassword);
    formData.append('confirmPassword', confirmPassword);
    
    try {
      const response = await fetch('php/alterar_senha.php', {
        method: 'POST',
        body: formData
      });
      
      const result = await response.json();
      
      if (result.success) {
        showAlert("Senha alterada com sucesso!", "success");
        document.getElementById("currentPassword").value = "";
        document.getElementById("newPassword").value = "";
        document.getElementById("confirmPassword").value = "";
      } else {
        showAlert(result.message, "danger");
      }
    } catch (error) {
      console.error("Erro ao alterar senha:", error);
      showAlert("Erro ao conectar com o servidor", "danger");
    }
  }

  async function deleteAccount() {
    try {
      const response = await fetch('php/excluir_conta.php');
      const result = await response.json();
      
      if (result.success) {
        showAlert("Conta excluída com sucesso. Redirecionando...", "success");
        setTimeout(() => {
          window.location.href = "../index.html";
        }, 2000);
      } else {
        showAlert(result.message, "danger");
      }
    } catch (error) {
      console.error("Erro ao excluir conta:", error);
      showAlert("Erro ao conectar com o servidor", "danger");
    }
  }

  function showAlert(message, type) {
    const alertDiv = document.createElement("div");
    alertDiv.className = `alert alert-${type}`;
    alertDiv.innerHTML = `
            <div class="alert-content">
                <i class="fas ${
                  type === "success"
                    ? "fa-check-circle"
                    : type === "danger"
                    ? "fa-exclamation-circle"
                    : "fa-info-circle"
                }"></i>
                <span>${message}</span>
            </div>
        `;

    alertDiv.style.position = "fixed";
    alertDiv.style.top = "20px";
    alertDiv.style.right = "20px";
    alertDiv.style.padding = "15px 20px";
    alertDiv.style.borderRadius = "var(--radius-md)";
    alertDiv.style.color = "white";
    alertDiv.style.zIndex = "1000";
    alertDiv.style.boxShadow = "var(--shadow-lg)";
    alertDiv.style.display = "flex";
    alertDiv.style.alignItems = "center";
    alertDiv.style.gap = "10px";
    alertDiv.style.maxWidth = "90%";
    alertDiv.style.animation = "fadeIn 0.3s ease-out";

    switch (type) {
      case "success":
        alertDiv.style.backgroundColor = "var(--success)";
        break;
      case "danger":
        alertDiv.style.backgroundColor = "var(--danger)";
        break;
      case "info":
        alertDiv.style.backgroundColor = "var(--info)";
        break;
      default:
        alertDiv.style.backgroundColor = "var(--primary)";
    }

    document.body.appendChild(alertDiv);

    setTimeout(() => {
      alertDiv.style.animation = "fadeOut 0.5s ease-out";
      setTimeout(() => alertDiv.remove(), 500);
    }, 3000);
  }
});

const style = document.createElement("style");
style.textContent = `
    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(-20px); }
        to { opacity: 1; transform: translateY(0); }
    }
    @keyframes fadeOut {
        from { opacity: 1; transform: translateY(0); }
        to { opacity: 0; transform: translateY(-20px); }
    }
    .active {
        box-shadow: 0 0 0 2px var(--primary) !important;
    }
`;
document.head.appendChild(style);