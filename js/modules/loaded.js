/**
 * 
 */

import puppeteer, { Browser } from 'puppeteer'
import { JSDOM } from 'jsdom'


/**
 * @typedef {object} PriceData
 * @property {string} old The old price.
 * @property {string} new The new price.
 */

class PriceScraper 
{
    #filePath

    #urls = []

    /**
     * @type {Browser}
     */
    #browser

    constructor (saveFilePath) {
        this.#filePath = saveFilePath
        
    }

    /**
     * 
     * @param {string} jsonData Data as json.
     */
    async run (jsonData) {
        await this.#setupPuppeteer()
        const gets = []
        for (const url of this.#urls) {
            gets.push(this.#getPriceFrom(url))
        }
        const result = await Promise.all(gets);
        await this.#browser.close()
        return result
    }

    addGameStoreUrl (url) {
        this.#urls.push(url);
    }

    async #setupPuppeteer () {
        this.#browser = await puppeteer.launch({
            headless: true,
            args: [
                '--no-sandbox',
                '--disable-blink-features=AutomationControlled',
            ]
        })
    }

    /**
     * 
     * @param {string|URL} url
     * @returns {PriceData} Price data from game page. 
     */
    async #getPriceFrom (url) {
        const content = await this.#getPageContent(url)
        const dom = new JSDOM(content, {  })
        const newPrices = this.#getPriceArrayFrom(dom, 'final')
        const oldPrices = this.#getPriceArrayFrom(dom, 'old')
        const price = {
            from: url,
            old: [...new Set(oldPrices)][0],
            new: [...new Set(newPrices)][0]}
        return price
    }

    #getPriceArrayFrom(dom, type) {
        return Array.from(dom.window.document.body.querySelectorAll(`div.${type}-price span.price`))
            .map(element => {
                const content = element.textContent.trim()
                return content
            })
    }

    async #getPageContent (url) {
        const page = await this.#browser.newPage()
        await page.setExtraHTTPHeaders({
            'User-Agent': 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/122.0.0.0 Safari/537.36'
        })
        await page.goto(url, { waitUntil: 'networkidle2' })
        return await page.content()
    }

    
}

const LOADED_STORE_URL = 'https://www.loaded.com/'

/**
 * 
 * @param {string} gameName Name of game.
 */
const createGameUrl = gameName => {
    const gameSlug = gameName
        .trim()
        .toLocaleLowerCase()
        .replaceAll(' ', '-')
        .replaceAll(':', '')
    return `${LOADED_STORE_URL}${gameSlug}-pc-steam`
}

const loaded = {
    PriceScraper,
    createGameUrl
}

export default loaded
