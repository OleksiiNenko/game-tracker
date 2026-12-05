import React from 'react';
import { BrowserRouter, Routes, Route, Link } from 'react-router-dom';
import Dashboard from './pages/Dashboard';
import PlayerList from './pages/PlayerList';
import PlayerProfile from './pages/PlayerProfile';
import Layout from './components/Layout';

export default function Main() {
    return (
        <BrowserRouter>
            <Routes>
                <Route path="/" element={<Layout />}>
                    <Route index element={<Dashboard />} />
                    <Route path="players" element={<PlayerList />} />
                    <Route path="players/:id" element={<PlayerProfile />} />
                </Route>
            </Routes>
        </BrowserRouter>
    );
}
