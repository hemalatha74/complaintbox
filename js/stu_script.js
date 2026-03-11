const container = document.querySelector('.container');
const signupbtn = document.querySelector('.signup-btn');
const loginbtn = document.querySelector('.login-btn');

signupbtn.addEventListener('click',()=>{
container.classList.add('active');
});
loginbtn.addEventListener('click',()=>{
container.classList.remove('active');
});