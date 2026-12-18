/**
 * SPK PRIORITY PROCUREMENT - MOORA Mathematical Engine
 * x*ij = xij / sqrt(sum(xij^2))
 * Yi   = sum(wj * x*ij [benefit]) - sum(wj * x*ij [cost])
 */
window.MOORA = {
    getDecisionMatrix() {
        const { alternatives, spareparts } = window.SPK_DATA;
        return alternatives.map(alt => {
            const sp = spareparts.find(s => s.code === alt.materialCode) || spareparts[0];
            return {
                altCode: alt.altCode,
                materialCode: sp.code,
                name: sp.name,
                category: sp.category,
                plant: alt.plant,
                period: alt.period,
                unit: sp.unit,
                currentStock: sp.currentStock,
                minStock: sp.minStock,
                neededQty: alt.neededQty,
                price: sp.price,
                leadTimeDays: sp.leadTimeDays,
                values: {
                    C1: Number(sp.criticality),
                    C2: Number(sp.demand),
                    C3: Number(sp.frequency),
                    C4: Number(sp.leadTimeScore),
                    C5: Number(sp.currentStock),
                    C6: Number((sp.price / 1000000).toFixed(2)),
                    C7: Number(sp.downtimeRisk)
                }
            };
        });
    },

    calculate() {
        const matrix = this.getDecisionMatrix();
        const criteria = window.SPK_DATA.criteria;
        const decimals = window.SPK_DATA.appInfo.decimals || 4;
        const thresholds = window.SPK_DATA.appInfo.thresholds || { high: 0.12, medium: 0.06 };

        // 1. Sum of squares & square root per criterion
        const denominators = {};
        const sumSquares = {};
        criteria.forEach(c => {
            const sq = matrix.reduce((acc, row) => acc + Math.pow(row.values[c.code] || 0, 2), 0);
            sumSquares[c.code] = sq;
            denominators[c.code] = Math.sqrt(sq) || 1;
        });

        // 2. Normalization & 3. Optimization
        const rows = matrix.map(row => {
            const normalized = {};
            const weighted = {};
            let benefitSum = 0;
            let costSum = 0;

            criteria.forEach(c => {
                const raw = row.values[c.code] || 0;
                const norm = raw / denominators[c.code];
                const w = (c.weight || 0) / 100;
                const wVal = norm * w;

                normalized[c.code] = norm;
                weighted[c.code] = wVal;

                if (c.type === 'benefit') {
                    benefitSum += wVal;
                } else {
                    costSum += wVal;
                }
            });

            const yi = benefitSum - costSum;
            let priority = 'Rendah';
            if (yi >= thresholds.high) priority = 'Tinggi';
            else if (yi >= thresholds.medium) priority = 'Sedang';

            return {
                ...row,
                normalized,
                weighted,
                benefitSum,
                costSum,
                yi,
                priority
            };
        });

        // 4. Sort descending by Yi and assign rank
        const ranked = [...rows].sort((a, b) => b.yi - a.yi).map((item, idx) => ({
            ...item,
            rank: idx + 1
        }));

        return {
            decimals,
            criteria,
            sumSquares,
            denominators,
            matrix: rows,
            ranked
        };
    }
};
