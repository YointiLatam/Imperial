import catalog from '../data/catalog.json';
export const products = catalog.products;
export const newProducts = catalog.newProducts;
export const allProducts = [...products, ...newProducts];
const brandLogos={Sachs:'/images/brands/sachs.svg',Mann:'/images/brands/mann.svg',Garrett:'/images/brands/garrett.png',Knorr:'/images/brands/knorr.svg',Wabco:'/images/brands/wabco.png',CEI:'/images/brands/cei.png'};
export const brandRecords = Object.fromEntries([...new Set(allProducts.map(p=>p.brand))].map(name=>[name,{name,logo:brandLogos[name]||null}]));
