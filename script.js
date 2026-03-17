const sampleRecipes = [
  {id:1,title:'Lemon Garlic Salmon',category:'dinner',time:'25 mins',servings:2,img:'https://www.eatingbirdfood.com/wp-content/uploads/2022/04/honey-lemon-garlic-salmon-hero.jpg',ingredients:['salmon fillets','lemon','garlic','olive oil','salt','pepper'],steps:['Preheat oven to 200°C','Mix garlic, lemon and oil','Brush on salmon and bake 12-15 mins']},
  {id:2,title:'Avocado Toast',category:'breakfast',time:'10 mins',servings:1,img:'https://cleananddelicious.com/wp-content/uploads/2025/01/avocado-toast.jpg',ingredients:['bread','avocado','salt','pepper','chili flakes'],steps:['Toast bread','Mash avocado, season','Spread and serve']},
  {id:3,title:'Cherry Tomato Pasta',category:'lunch',time:'20 mins',servings:2,img:'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcT3KQh02AdnOu7Y18momZIgqdpWcWGSp2jYBw&s',ingredients:['pasta','cherry tomatoes','garlic','basil','olive oil'],steps:['Cook pasta','Sauté garlic and tomatoes','Toss with pasta and basil']},
  {id:4,title:'Chocolate Mousse',category:'dessert',time:'30 mins',servings:4,img:'https://www.allrecipes.com/thmb/h1-rRJcI_8AMavPqqlBnwVIO3vA=/1500x0/filters:no_upscale():max_bytes(150000):strip_icc()/IMG_8145_Chocolate-Mousse-for-Beginners-4x3-cropped-757ae43035ff48cc8bc9ccffbd6cf3b7.jpg',ingredients:['dark chocolate','eggs','sugar','cream'],steps:['Melt chocolate','Whip eggs and sugar','Fold and chill']},
  {id:5,title:'Quick Chicken Stir-fry',category:'dinner',time:'18 mins',servings:2,img:'https://i2.wp.com/www.downshiftology.com/wp-content/uploads/2021/05/Chicken-Stir-Fry-main.jpg',ingredients:['chicken','soy sauce','vegetables','garlic'],steps:['Slice and marinate chicken','Stir-fry veggies','Add chicken and sauce']},
  {id:6,title:'Fluffy Pancakes',category:'breakfast',time:'20 mins',servings:4,img:'https://kitchenfunwithmy3sons.com/wp-content/uploads/2022/06/fluffy-pancakes-feature.jpg',ingredients:['flour','milk','egg','baking powder','sugar'],steps:['Mix dry ingredients','Add milk and egg','Cook on griddle']},
  {id:7,title:'Caesar Salad',category:'lunch',time:'15 mins',servings:2,img:'https://media.chefdehome.com/740/0/0/caesar/classic-caesar-salad.jpg',ingredients:['romaine lettuce','croutons','parmesan','caesar dressing'],steps:['Toss lettuce with dressing','Add croutons and parmesan']},
  {id:8,title:'Beef Tacos',category:'dinner',time:'25 mins',servings:4,img:'https://feelgoodfoodie.net/wp-content/uploads/2024/04/Ground-Beef-Tacos-TIMG.jpg',ingredients:['ground beef','taco shells','lettuce','cheese','salsa'],steps:['Cook beef with spices','Assemble tacos with toppings']},
  {id:9,title:'Berry Parfait',category:'dessert',time:'10 mins',servings:2,img:'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcT37zvtXaYOUW2E7JvOc6fN104917ka57pZMA&s',ingredients:['yogurt','mixed berries','granola','honey'],steps:['Layer yogurt, berries, granola','Drizzle honey and serve']},
  {id:10,title:'Veggie Curry',category:'dinner',time:'35 mins',servings:4,img:'https://images.immediate.co.uk/production/volatile/sites/30/2022/06/Courgette-curry-c295fa0.jpg',ingredients:['assorted vegetables','coconut milk','curry paste','onion','garlic'],steps:['Sauté onion and spices','Add vegetables and coconut milk','Simmer until tender']}
];

const recipesEl = document.getElementById('recipes');
const searchEl = document.getElementById('search');
const categoryEl = document.getElementById('category');
const modal = document.getElementById('modal');
const modalBody = document.getElementById('modal-body');
const closeModalBtn = document.getElementById('close-modal');

function render(recipes){
  recipesEl.innerHTML = '';
  if(recipes.length===0){recipesEl.innerHTML='<p>No recipes found.</p>';return}
  recipes.forEach(r=>{
    const card = document.createElement('article');
    card.className='card';
    card.innerHTML = `
      <img src="${r.img}" alt="${r.title}">
      <div class="body">
        <h3>${r.title}</h3>
        <div class="meta">${r.category} • ${r.time} • Serves ${r.servings||2}</div>
        <div style="margin-top:12px"><button class="btn" data-id="${r.id}">View</button></div>
      </div>`;
    recipesEl.appendChild(card);
  });
}

function openModal(recipe){
  modalBody.innerHTML = `
    <h2>${recipe.title}</h2>
    <img src="${recipe.img}" alt="${recipe.title}" style="width:100%;height:220px;object-fit:cover;border-radius:6px;margin:8px 0">
    <p class="meta">${recipe.category} • ${recipe.time}</p>
    <h4>Ingredients</h4>
    <ul>${recipe.ingredients.map(i=>`<li>${i}</li>`).join('')}</ul>
    <h4>Steps</h4>
    <ol>${recipe.steps.map(s=>`<li>${s}</li>`).join('')}</ol>
  `;
  modal.setAttribute('aria-hidden','false');
}

function closeModal(){modal.setAttribute('aria-hidden','true');modalBody.innerHTML='';}

recipesEl.addEventListener('click',e=>{
  const btn = e.target.closest('button[data-id]');
  if(!btn) return;
  const id = Number(btn.dataset.id);
  const r = sampleRecipes.find(x=>x.id===id);
  if(r) openModal(r);
});

closeModalBtn.addEventListener('click',closeModal);
modal.addEventListener('click',e=>{if(e.target===modal)closeModal();});

function applyFilter(){
  const q = searchEl.value.trim().toLowerCase();
  const cat = categoryEl.value;
  const out = sampleRecipes.filter(r=>{
    const matchesCat = cat==='all' || r.category===cat;
    const text = (r.title+' '+(r.ingredients||[]).join(' ')).toLowerCase();
    const matchesQ = q==='' || text.includes(q);
    return matchesCat && matchesQ;
  });
  render(out);
}

searchEl.addEventListener('input',()=>applyFilter());
categoryEl.addEventListener('change',()=>applyFilter());

// initial render
render(sampleRecipes);
