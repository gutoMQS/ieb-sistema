const loginScreen = document.querySelector("#login-screen");
const appScreen = document.querySelector("#app-screen");
const loginForm = document.querySelector("#login-form");
const logoutButton = document.querySelector("#logout-button");
const togglePassword = document.querySelector("#toggle-password");
const passwordInput = document.querySelector("#senha");
const menuToggle = document.querySelector("#menu-toggle");
const confirmDialog = document.querySelector("#confirm-dialog");
const confirmDialogTitle = document.querySelector("#confirm-dialog-title");
const confirmDialogMessage = document.querySelector("#confirm-dialog-message");
const confirmDialogSubmit = document.querySelector("#confirm-dialog-submit");
const changePasswordDialog = document.querySelector("#change-password-dialog");
const openPasswordDialog = document.querySelector("[data-open-password-dialog]");
const closePasswordDialog = document.querySelector("[data-close-password-dialog]");
let pendingConfirmForm = null;

if (loginForm && loginScreen) {
  loginForm.addEventListener("submit", () => {
    loginForm.querySelector(".primary-button").disabled = true;
  });
}

if (logoutButton && appScreen) {
  logoutButton.addEventListener("click", () => {
    appScreen.classList.remove("menu-open");
  });
}

if (togglePassword && passwordInput) {
  togglePassword.addEventListener("click", () => {
    const isPassword = passwordInput.type === "password";
    passwordInput.type = isPassword ? "text" : "password";
    togglePassword.setAttribute("aria-label", isPassword ? "Ocultar senha" : "Mostrar senha");
    togglePassword.title = isPassword ? "Ocultar senha" : "Mostrar senha";
  });
}

if (menuToggle && appScreen) {
  menuToggle.addEventListener("click", () => {
    appScreen.classList.toggle("menu-open");
  });
}

document.querySelectorAll("form[data-confirm-message]").forEach((form) => {
  form.addEventListener("submit", (event) => {
    if (!confirmDialog) {
      return;
    }

    event.preventDefault();
    pendingConfirmForm = form;
    confirmDialogTitle.textContent = form.dataset.confirmTitle || "Confirmar ação";
    confirmDialogMessage.textContent = form.dataset.confirmMessage || "Tem certeza que deseja continuar?";
    confirmDialog.showModal();
  });
});

if (confirmDialog && confirmDialogSubmit) {
  confirmDialog.addEventListener("close", () => {
    if (confirmDialog.returnValue !== "confirm" || !pendingConfirmForm) {
      pendingConfirmForm = null;
      return;
    }

    const form = pendingConfirmForm;
    pendingConfirmForm = null;
    form.removeAttribute("data-confirm-message");
    form.submit();
  });
}

if (changePasswordDialog && openPasswordDialog) {
  openPasswordDialog.addEventListener("click", () => {
    changePasswordDialog.showModal();
    document.querySelector(".user-menu")?.removeAttribute("open");
  });
}

if (changePasswordDialog && closePasswordDialog) {
  closePasswordDialog.addEventListener("click", () => {
    changePasswordDialog.close();
  });
}

document.querySelectorAll("dialog[data-auto-open-dialog]").forEach((dialog) => {
  if (typeof dialog.showModal === "function") {
    dialog.showModal();
  } else {
    dialog.setAttribute("open", "");
  }
});

const lookupDialog = document.querySelector("#proposal-lookup-dialog");
const lookupOpenButton = document.querySelector("[data-open-lookup]");
const lookupSearch = document.querySelector("[data-lookup-search]");
const lookupOptions = document.querySelectorAll("[data-lookup-option]");
const proposalPersonId = document.querySelector("#proposal-person-id");
const proposalPersonLabel = document.querySelector("#proposal-person-label");
const proposalPersonDocument = document.querySelector("#proposal-person-document");

if (lookupDialog && lookupOpenButton) {
  lookupOpenButton.addEventListener("click", () => {
    lookupDialog.showModal();
    lookupSearch?.focus();
  });
}

if (lookupSearch) {
  lookupSearch.addEventListener("input", () => {
    const term = lookupSearch.value.trim().toLowerCase();

    lookupOptions.forEach((option) => {
      const text = option.dataset.searchText || "";
      option.hidden = term !== "" && !text.includes(term);
    });
  });
}

lookupOptions.forEach((option) => {
  option.addEventListener("click", () => {
    if (proposalPersonId) {
      proposalPersonId.value = option.dataset.personId || "";
    }

    if (proposalPersonLabel) {
      proposalPersonLabel.textContent = option.dataset.personName || "Pessoa selecionada";
    }

    if (proposalPersonDocument) {
      proposalPersonDocument.textContent = option.dataset.personDocument || "CPF não informado";
    }

    lookupDialog?.close();
  });
});

const onlyDigits = (value) => value.replace(/\D/g, "");

const maskCpf = (value) =>
  onlyDigits(value)
    .slice(0, 11)
    .replace(/(\d{3})(\d)/, "$1.$2")
    .replace(/(\d{3})(\d)/, "$1.$2")
    .replace(/(\d{3})(\d{1,2})$/, "$1-$2");

const maskCep = (value) =>
  onlyDigits(value)
    .slice(0, 8)
    .replace(/(\d{5})(\d)/, "$1-$2");

const maskPhone = (value) => {
  const digits = onlyDigits(value).slice(0, 11);

  if (digits.length <= 10) {
    return digits
      .replace(/(\d{2})(\d)/, "($1) $2")
      .replace(/(\d{4})(\d)/, "$1-$2");
  }

  return digits
    .replace(/(\d{2})(\d)/, "($1) $2")
    .replace(/(\d{5})(\d)/, "$1-$2");
};

const isValidCpf = (value) => {
  const digits = onlyDigits(value);

  if (digits.length !== 11 || /^(\d)\1{10}$/.test(digits)) {
    return false;
  }

  for (let position = 9; position < 11; position += 1) {
    let sum = 0;

    for (let index = 0; index < position; index += 1) {
      sum += Number(digits[index]) * (position + 1 - index);
    }

    let checkDigit = (sum * 10) % 11;
    checkDigit = checkDigit === 10 ? 0 : checkDigit;

    if (checkDigit !== Number(digits[position])) {
      return false;
    }
  }

  return true;
};

const masks = {
  cep: maskCep,
  cpf: maskCpf,
  phone: maskPhone,
};

document.querySelectorAll("[data-mask]").forEach((input) => {
  const mask = masks[input.dataset.mask];

  if (!mask) {
    return;
  }

  input.value = mask(input.value);

  input.addEventListener("input", () => {
    input.value = mask(input.value);

    if (input.dataset.mask === "cpf") {
      input.setCustomValidity(input.value && !isValidCpf(input.value) ? "Informe um CPF válido." : "");
    }
  });

  input.addEventListener("blur", () => {
    if (input.dataset.mask === "cpf") {
      input.setCustomValidity(input.value && !isValidCpf(input.value) ? "Informe um CPF válido." : "");
    }
  });
});
