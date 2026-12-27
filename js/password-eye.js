// Eye button in the password fields: shows or hides the password.
// Each .show button names its input in data-target. The CSS picks the eye from aria-pressed.
for (const button of document.querySelectorAll('.show')) {
  const input = document.getElementById(button.dataset.target);

  button.addEventListener('click', () => {
    const visible = input.type === 'password';
    input.type = visible ? 'text' : 'password';
    button.setAttribute('aria-pressed', visible);
  });
}
