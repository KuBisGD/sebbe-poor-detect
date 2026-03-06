/**
 * 
 */

import loaded from './modules/loaded.js'
import { readFile } from 'fs/promises'
import logResults from './modules/log-results.js';

const scraper = new loaded.PriceScraper('test.json');

const content = await readFile('./src/data/wish_list_save.json');

const data = JSON.parse(content);

for (const game of data) {
    const url = loaded.createGameUrl(game.name)
    scraper.addGameStoreUrl(url)
}

const result = await scraper.run();

await logResults(data, result)