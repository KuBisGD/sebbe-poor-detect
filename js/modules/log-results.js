/**
 * 
 */

import { getEcbRate } from './currency.js'

/**
 * @typedef {object} WishList
 * @property {string} name name of game.
 * @property {?PriceData} price price data.
 */

/**
 * @typedef {object} PriceData
 * @property {string} currency type of currency.
 * @property {number} initial initial price.
 * @property {number} final price after discount.
 * @property {number} discount_percent discount amount.
 * @property {string} initial_formatted initial price formatted.
 * @property {string} final_formatted price after discount formatted.
 */

/**
 * @typedef {object} LoadedData
 * @property {string} from url were data was scraped.
 * @property {string|undefined} old old price.
 * @property {string|undefined} new price after discount.
 */

/**
 * 
 * @param {WishList[]} wishListData 
 * @param {LoadedData[]} loadedData 
 */
const logResults = async (wishListData, loadedData) => {
    const rate = await getEcbRate('SEK')
    const SEPARATOR = '-'.repeat(20)
    console.log(SEPARATOR)
    for (let i = 0; i < wishListData.length; i++) {
        const wish = wishListData[i]
        const loaded = loadedData[i]

        if (typeof loaded.new === 'undefined' || wish.price === null) {
            continue
        }

        console.log(wish.name)
        const priceFloat = Number.parseFloat(wish.price.final_formatted.replace('€', '').replace(',', '.'))
        const priceSek = priceFloat * rate
        console.log(`Steam: ${priceSek.toFixed(2)} SEK`)
        console.log(`Loaded: ${loaded.new.replace('SEK', '')} SEK`)
        console.log(SEPARATOR)

    }
}

export default logResults
