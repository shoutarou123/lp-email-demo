document.addEventListener("DOMContentLoaded", function () {
    const form = document.getElementById("contactForm");
    const submitButton = form.querySelector(".button--submit");

    // Real-time validation functions
    function validateName(input) {
        const value = input.value.trim();
        const errorElement = input.parentNode.querySelector(".error__message");

        // Remove existing error
        if (errorElement) {
            errorElement.remove();
        }
        input.classList.remove("form-group__input--error");

        if (!value) {
            showError(input, `ご担当者様 氏名は必須項目です。`);
            return false;
        }

        // Check for English only + no spaces + 8+ characters
        if (/^[a-zA-Z\s]+$/.test(value) && value.length >= 8) {
            showError(input, `不正な文字列です。`);
            return false;
        }

        return true;
    }

    function validateEmail(input) {
        const value = input.value.trim();
        const errorElement = input.parentNode.querySelector(".error__message");

        // Remove existing error
        if (errorElement) {
            errorElement.remove();
        }
        input.classList.remove("form-group__input--error");

        if (!value) {
            showError(input, "メールアドレスは必須項目です。");
            return false;
        }

        const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        if (!emailPattern.test(value)) {
            showError(input, "メールアドレスの形式が正しくありません。");
            return false;
        }

        return true;
    }

    function validatePhone(input) {
        const value = input.value.trim();
        const errorElement = input.parentNode.querySelector(".error__message");

        // Remove existing error
        if (errorElement) {
            errorElement.remove();
        }
        input.classList.remove("form-group__input--error");

        if (!value) {
            showError(input, "電話番号は必須項目です。");
            return false;
        }

        if (!/^[0-9]{10,11}$/.test(value)) {
            showError(input, "電話番号はハイフン無し英数字のみで入力してください。");
            return false;
        }

        return true;
    }

    function validatePrivacyCheckbox(input) {
        const container = input.closest(".form-group");
        const errorElement = container.querySelector(".error__message");

        // Remove existing error
        if (errorElement) {
            errorElement.remove();
        }
        input.classList.remove("form-group__input--error");

        if (!input.checked) {
            showError(input, "プライバシーポリシーへの同意は必須です。", container);
            return false;
        }

        return true;
    }

    function validateRequired(input, fieldName) {
        const value = input.value.trim();
        const errorElement = input.parentNode.querySelector(".error__message");

        // Remove existing error
        if (errorElement) {
            errorElement.remove();
        }
        input.classList.remove("form-group__input--error");

        if (!value) {
            showError(input, `${fieldName}は必須項目です。`);
            return false;
        }

        return true;
    }

    function showError(input, message, target) {
        input.classList.add("form-group__input--error");
        const errorSpan = document.createElement("span");
        errorSpan.className = "error__message";
        errorSpan.textContent = message;
        (target || input.parentNode).appendChild(errorSpan);
    }

    // Add event listeners for real-time validation
    // const lastNameInput = form.querySelector('input[name="last_name"]');
    // const firstNameInput = form.querySelector('input[name="first_name"]');
    const fullNameInput = form.querySelector('input[name="full_name"]');
    const emailInput = form.querySelector('input[name="email"]');
    const phoneInput = form.querySelector('input[name="phone"]');
    const companyInput = form.querySelector('input[name="company"]');
    const departmentInput = form.querySelector('input[name="department"]');
    const positionInput = form.querySelector('input[name="position"]');
    const privacyInput = form.querySelector('input[name="privacy"]');
    const inquiryInput = form.querySelector('textarea[name="inquiry"]');

    // Real-time validation
    // lastNameInput.addEventListener('blur', function() {
    //     validateName(this, '姓');
    // });

    // firstNameInput.addEventListener('blur', function() {
    //     validateName(this, '名');
    // });
    fullNameInput.addEventListener("blur", function () {
        validateName(this);
    });

    emailInput.addEventListener("blur", function () {
        validateEmail(this);
    });

    phoneInput.addEventListener("blur", function () {
        validatePhone(this);
    });

    // Auto-format phone number (remove non-digits)
    phoneInput.addEventListener("input", function () {
        this.value = this.value.replace(/[^0-9]/g, "");
    });

    companyInput.addEventListener("blur", function () {
        validateRequired(this, "企業名");
    });

    departmentInput.addEventListener("blur", function () {
        validateRequired(this, "部署名");
    });

    positionInput.addEventListener("blur", function () {
        validateRequired(this, "役職");
    });

    privacyInput.addEventListener("change", function () {
        validatePrivacyCheckbox(this);
    });

    // Inquiry is now optional, no real-time validation needed

    // Form submission validation
    form.addEventListener("submit", function (e) {
        let isValid = true;

        // Clear all existing errors
        const errorMessages = form.querySelectorAll(".error__message");
        errorMessages.forEach((error) => error.remove());

        const errorInputs = form.querySelectorAll(".form-group__input--error");
        errorInputs.forEach((input) => input.classList.remove("form-group__input--error"));

        // Validate all fields
        if (!validateName(fullNameInput)) isValid = false;
        if (!validateEmail(emailInput)) isValid = false;
        if (!validatePhone(phoneInput)) isValid = false;
        if (!validateRequired(companyInput, "企業名")) isValid = false;
        if (!validateRequired(departmentInput, "部署名")) isValid = false;
        if (!validateRequired(positionInput, "役職")) isValid = false;
        if (!validatePrivacyCheckbox(privacyInput)) isValid = false;
        // Inquiry is now optional, no validation needed

        if (!isValid) {
            e.preventDefault();
            console.log("ダメです");
            // Scroll to first error
            const firstError = form.querySelector(".form-group__input--error");
            if (firstError) {
                firstError.scrollIntoView({
                    behavior: "smooth",
                    block: "center",
                });
                firstError.focus();
            }
        } else {
            // Disable submit button to prevent double submission
            submitButton.disabled = true;
            submitButton.textContent = "送信中...";
        }
    });

    // Handle "その他" checkbox for SNS
    const snsOtherCheckbox = form.querySelector('input[value="その他"]');
    const snsOtherText = form.querySelector('input[name="sns_other"]');

    // チェックボックスのラベルクリック時のスクロール問題を防ぐ
    const checkboxLabels = form.querySelectorAll(".checkbox-group__label");
    checkboxLabels.forEach((label) => {
        label.addEventListener("click", function (e) {
            // デフォルトの動作を防ぐ
            e.preventDefault();
            e.stopPropagation();
            e.stopImmediatePropagation();

            // 対応するチェックボックスを手動で切り替え
            const checkbox = this.querySelector('input[type="checkbox"]');
            if (checkbox) {
                checkbox.checked = !checkbox.checked;

                // チェックボックスのchangeイベントを手動で発火
                const changeEvent = new Event("change", { bubbles: true });
                checkbox.dispatchEvent(changeEvent);
            }

            // スクロール位置を固定
            const currentScroll = window.pageYOffset;
            setTimeout(() => {
                window.scrollTo(0, currentScroll);
            }, 0);
        });
    });

    // チェックボックス自体のクリックイベントも制御
    const checkboxes = form.querySelectorAll('input[type="checkbox"]');
    checkboxes.forEach((checkbox) => {
        checkbox.addEventListener("click", function (e) {
            e.stopPropagation();
            e.stopImmediatePropagation();
        });
    });

    if (snsOtherCheckbox && snsOtherText) {
        snsOtherCheckbox.addEventListener("change", function () {
            if (this.checked) {
                snsOtherText.focus();
            } else {
                snsOtherText.value = "";
            }
        });

        snsOtherText.addEventListener("input", function () {
            if (this.value.trim()) {
                snsOtherCheckbox.checked = true;
            }
        });

        // フォーカス時のスクロールを防ぐ
        snsOtherText.addEventListener("focus", function (e) {
            // スクロール位置を固定
            const currentScroll = window.pageYOffset;
            setTimeout(() => {
                window.scrollTo(0, currentScroll);
            }, 0);
        });
    }

    // Info body toggle functionality
    const infoButton = document.querySelector(".info__button");
    const infoBody = document.querySelector(".info__body");
    const buttonText = infoButton?.querySelector(".info__button-text");

    if (infoButton && infoBody) {
        infoButton.addEventListener("click", function () {
            const isExpanded = infoBody.classList.contains("expanded");

            if (isExpanded) {
                infoBody.classList.remove("expanded");
                if (buttonText) {
                    buttonText.textContent = "続きを見る";
                }

                // Scroll to #contact section when closing
                const contactSection = document.getElementById("contact");
                if (contactSection) {
                    const headerHeight = document.querySelector(".c-header")?.offsetHeight || 60;
                    const elementPosition = contactSection.getBoundingClientRect().top + window.pageYOffset;
                    const offsetPosition = elementPosition - headerHeight;

                    window.scrollTo({
                        top: offsetPosition,
                        behavior: "smooth",
                    });
                }
            } else {
                infoBody.classList.add("expanded");
                if (buttonText) {
                    buttonText.textContent = "閉じる";
                }
            }
        });
    }
});
