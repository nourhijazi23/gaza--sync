function togglePassword(){
  const input=document.getElementById('loginPass');
  const button=document.getElementById('passwordToggle');
  if(!input||!button)return;
  const show=input.type==='password';
  input.type=show?'text':'password';
  button.textContent=show?'ط¥ط®ظپط§ط،':'ط¥ط¸ظ‡ط§ط±';
  button.setAttribute('aria-label',show?'ط¥ط®ظپط§ط، ظƒظ„ظ…ط© ط§ظ„ظ…ط±ظˆط±':'ط¥ط¸ظ‡ط§ط± ظƒظ„ظ…ط© ط§ظ„ظ…ط±ظˆط±');
}