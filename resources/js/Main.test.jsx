import React from 'react';
import { cleanup, fireEvent, render, screen } from '@testing-library/react';
import { afterEach, beforeEach, describe, expect, it, vi } from 'vitest';
import Main from './Main';
import api from './services/api';

vi.mock('./services/api', () => ({
    default: { get: vi.fn() },
}));

const player = {
    id: 7,
    username: 'Rook',
    level: 12,
    experience: 640,
};

const match = {
    id: 3,
    server_name: 'Kyiv Arena',
    map: 'Harbor',
    status: 'active',
    started_at: '2025-12-10T20:00:00Z',
};

beforeEach(() => {
    api.get.mockReset();
    window.history.replaceState({}, '', '/');
});

afterEach(cleanup);

describe('Game Tracker', () => {
    it('shows matches and links to their players', async () => {
        api.get.mockResolvedValue({ data: [{ ...match, players: [player] }] });

        render(<Main />);

        expect(screen.getByText('Loading matches...')).toBeTruthy();
        expect(await screen.findByText('Server: Kyiv Arena')).toBeTruthy();
        expect(screen.getByText('Map: Harbor')).toBeTruthy();
        expect(screen.getByRole('link', { name: 'Rook' }).getAttribute('href')).toBe('/players/7');
        expect(api.get).toHaveBeenCalledWith('/game-matches');
    });

    it('opens a player profile from the player list and shows match history', async () => {
        window.history.replaceState({}, '', '/players');
        api.get
            .mockResolvedValueOnce({ data: [player] })
            .mockResolvedValueOnce({
                data: {
                    ...player,
                    matches: [{ ...match, pivot: { is_winner: true, score: 42, team: 'Blue' } }],
                },
            });

        render(<Main />);

        fireEvent.click(await screen.findByRole('link', { name: /Rook/ }));

        expect(await screen.findByRole('heading', { name: 'Rook' })).toBeTruthy();
        expect(screen.getByText('Victory')).toBeTruthy();
        expect(screen.getByText('Score: 42')).toBeTruthy();
        expect(screen.getByText('Team: Blue')).toBeTruthy();
        expect(api.get).toHaveBeenNthCalledWith(1, '/players');
        expect(api.get).toHaveBeenNthCalledWith(2, '/players/7');
    });

    it('shows an empty match history on a direct profile visit', async () => {
        window.history.replaceState({}, '', '/players/7');
        api.get.mockResolvedValue({ data: { ...player, matches: [] } });

        render(<Main />);

        expect(await screen.findByText('No matches found.')).toBeTruthy();
        expect(api.get).toHaveBeenCalledWith('/players/7');
    });
});
