import type { DialogEvent, Severity } from '../types/api';
import { SEVERITY_WEIGHT } from './labels';

export function maxSeverity(events: DialogEvent[] | undefined): Severity | null {
    if (!events?.length) {
        return null;
    }

    return events.reduce<Severity>(
        (worst, event) => (SEVERITY_WEIGHT[event.severity] > SEVERITY_WEIGHT[worst] ? event.severity : worst),
        'low',
    );
}

export function sortBySeverity(events: DialogEvent[]): DialogEvent[] {
    return [...events].sort((a, b) => SEVERITY_WEIGHT[b.severity] - SEVERITY_WEIGHT[a.severity]);
}
