/**
 * 
 */

import { JSDOM } from 'jsdom'

/**
 * 
 * @param {string} currency currency key.
 * @returns {number} rate.
 */
export const getEcbRate = async currency => {
  const res = await fetch('https://www.ecb.europa.eu/stats/eurofxref/eurofxref-daily.xml');
  const xml = await res.text();
  const dom = new JSDOM(xml);
  const sekNode = [...dom.window.document.body.querySelectorAll('Cube[currency]')]
    .find(n => n.getAttribute('currency') === currency);
  return parseFloat(sekNode.getAttribute("rate"));
}

export const convertEuroStringToSek = async str => {
  const eur = Number.parseFloat(str.replace("€", "").replace(",", "."));
  const rate = await getEurToSekRate();
  return eur * rate;
}
